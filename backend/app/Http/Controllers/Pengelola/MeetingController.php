<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\PracticumClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MeetingController extends Controller
{
    /**
     * Mengambil ID kelas yang menjadi tanggung jawab pengelola.
     * Pengelola dapat bertugas sebagai dosen maupun asisten.
     */
    private function authorizedClassIds(): array
    {
        $pengelolaId = auth()->user()->pengelolaProfile?->id;

        if (!$pengelolaId) {
            return [];
        }

        return PracticumClass::query()
            ->where(function ($query) use ($pengelolaId) {
                $query->where('lecturer_id', $pengelolaId)
                    ->orWhereHas('assistants', function ($assistantQuery) use ($pengelolaId) {
                        $assistantQuery->where(
                            'pengelola_profiles.id',
                            $pengelolaId
                        );
                    });
            })
            ->pluck('id')
            ->toArray();
    }

    /**
     * Mengambil query pertemuan berdasarkan kelas yang diizinkan.
     */
    private function authorizedMeetings(array $classIds)
    {
        return Meeting::query()
            ->whereIn('class_id', $classIds);
    }

    /**
     * Memeriksa bentrok jadwal dalam kelas yang sama.
     */
    private function hasScheduleConflict(
        int $classId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $exceptMeetingId = null
    ): bool {
        $query = Meeting::query()
            ->where('class_id', $classId)
            ->whereDate('meeting_date', $date)
            ->where('status', '!=', 'dibatalkan')
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($exceptMeetingId !== null) {
            $query->where('id', '!=', $exceptMeetingId);
        }

        return $query->exists();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classIds = $this->authorizedClassIds();

        $meetings = $this->authorizedMeetings($classIds)
            ->with([
                'practicumClass.practicum',
                'practicumClass.academicPeriod',
            ])
            ->orderByDesc('meeting_date')
            ->orderBy('start_time')
            ->paginate(10);

        $classes = PracticumClass::query()
            ->whereIn('id', $classIds)
            ->with(['practicum', 'academicPeriod'])
            ->orderBy('class_code')
            ->get();

        return view('pengelola.meetings.index', compact(
            'meetings',
            'classes'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classIds = $this->authorizedClassIds();

        $classes = PracticumClass::query()
            ->whereIn('id', $classIds)
            ->with(['practicum', 'academicPeriod'])
            ->orderBy('class_code')
            ->get();

        return view('pengelola.meetings.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $classIds = $this->authorizedClassIds();

        $validated = $request->validate([
            'class_id' => [
                'required',
                'integer',
                Rule::in($classIds),
            ],
            'meeting_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('meetings', 'meeting_number')
                    ->where('class_id', $request->class_id),
            ],
            'topic' => [
                'required',
                'string',
                'max:255',
            ],
            'meeting_date' => [
                'required',
                'date',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
        ], [
            'class_id.required' => 'Kelas praktikum wajib dipilih.',
            'class_id.in' => 'Kelas tidak termasuk kelas yang ditugaskan kepada Anda.',
            'meeting_number.required' => 'Nomor pertemuan wajib diisi.',
            'meeting_number.unique' => 'Nomor pertemuan tersebut sudah digunakan pada kelas ini.',
            'meeting_number.min' => 'Nomor pertemuan minimal 1.',
            'topic.required' => 'Topik pertemuan wajib diisi.',
            'meeting_date.required' => 'Tanggal pertemuan wajib diisi.',
            'meeting_date.date' => 'Format tanggal tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.after' => 'Waktu selesai harus lebih besar daripada waktu mulai.',
        ]);

        if ($this->hasScheduleConflict(
            (int) $validated['class_id'],
            $validated['meeting_date'],
            $validated['start_time'],
            $validated['end_time']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Jadwal bertabrakan dengan pertemuan lain pada kelas dan tanggal yang sama.',
                ]);
        }

        Meeting::create([
            ...$validated,
            'status' => 'terjadwal',
        ]);

        return redirect()
            ->route('pengelola.meetings.index')
            ->with('success', 'Jadwal pertemuan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $meeting = $this->authorizedMeetings(
            $this->authorizedClassIds()
        )
            ->with([
                'practicumClass.practicum',
                'practicumClass.academicPeriod',
                'attendances',
            ])
            ->findOrFail($id);

        return view('pengelola.meetings.show', compact('meeting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $classIds = $this->authorizedClassIds();

        $meeting = $this->authorizedMeetings($classIds)
            ->findOrFail($id);

        $classes = PracticumClass::query()
            ->whereIn('id', $classIds)
            ->with(['practicum', 'academicPeriod'])
            ->orderBy('class_code')
            ->get();

        return view('pengelola.meetings.edit', compact(
            'meeting',
            'classes'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $classIds = $this->authorizedClassIds();

        $meeting = $this->authorizedMeetings($classIds)
            ->findOrFail($id);

        $validated = $request->validate([
            'class_id' => [
                'required',
                'integer',
                Rule::in($classIds),
            ],
            'meeting_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('meetings', 'meeting_number')
                    ->where('class_id', $request->class_id)
                    ->ignore($meeting->id),
            ],
            'topic' => [
                'required',
                'string',
                'max:255',
            ],
            'meeting_date' => [
                'required',
                'date',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
        ], [
            'class_id.required' => 'Kelas praktikum wajib dipilih.',
            'class_id.in' => 'Kelas tidak termasuk kelas yang ditugaskan kepada Anda.',
            'meeting_number.required' => 'Nomor pertemuan wajib diisi.',
            'meeting_number.unique' => 'Nomor pertemuan tersebut sudah digunakan pada kelas ini.',
            'meeting_number.min' => 'Nomor pertemuan minimal 1.',
            'topic.required' => 'Topik pertemuan wajib diisi.',
            'meeting_date.required' => 'Tanggal pertemuan wajib diisi.',
            'meeting_date.date' => 'Format tanggal tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'end_time.required' => 'Waktu selesai wajib diisi.',
            'end_time.after' => 'Waktu selesai harus lebih besar daripada waktu mulai.',
        ]);

        if ($this->hasScheduleConflict(
            (int) $validated['class_id'],
            $validated['meeting_date'],
            $validated['start_time'],
            $validated['end_time'],
            $meeting->id
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_time' => 'Jadwal bertabrakan dengan pertemuan lain pada kelas dan tanggal yang sama.',
                ]);
        }

        $meeting->update($validated);

        return redirect()
            ->route('pengelola.meetings.index')
            ->with('success', 'Jadwal pertemuan berhasil diperbarui.');
    }

    /**
     * Membatalkan pertemuan tanpa menghapus data permanen.
     */
    public function destroy(string $id)
    {
        $meeting = $this->authorizedMeetings(
            $this->authorizedClassIds()
        )
            ->findOrFail($id);

        if ($meeting->status === 'dibatalkan') {
            return redirect()
                ->route('pengelola.meetings.index')
                ->with('error', 'Pertemuan tersebut sudah dibatalkan.');
        }

        $meeting->update([
            'status' => 'dibatalkan',
        ]);

        return redirect()
            ->route('pengelola.meetings.index')
            ->with('success', 'Pertemuan berhasil dibatalkan.');
    }
}
