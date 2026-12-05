<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\ClassMembership;
use App\Models\Meeting;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(Request $request): View
    {
        $assignedClasses = $this->attendanceService->getAssignedClassesForUser($request->user());

        $selectedClass = null;
        if ($assignedClasses->isNotEmpty()) {
            $requestedClassId = $request->integer('class_id');
            $selectedClass = $requestedClassId
                ? $assignedClasses->firstWhere('id', $requestedClassId)
                : $assignedClasses->first();

            if (! $selectedClass && $requestedClassId) {
                abort(403, 'Anda tidak memiliki akses pada kelas yang dipilih.');
            }
        }

        $tab = $request->input('tab') === 'recap' ? 'recap' : 'input';
        $meetings = collect();
        $selectedMeeting = null;
        $memberships = collect();
        $existingAttendances = collect();
        $recap = [
            'meetings' => collect(),
            'rows' => collect(),
            'average_percentage' => 0.0,
        ];

        if ($selectedClass) {
            $meetings = $selectedClass->meetings()
                ->orderBy('meeting_number')
                ->get();

            if ($meetings->isNotEmpty()) {
                $requestedMeetingId = $request->integer('meeting_id');
                $selectedMeeting = $requestedMeetingId
                    ? $meetings->firstWhere('id', $requestedMeetingId)
                    : $meetings->last();

                if (! $selectedMeeting) {
                    $selectedMeeting = $meetings->last();
                }
            }

            if ($selectedMeeting) {
                $memberships = ClassMembership::with(['student'])
                    ->where('class_id', $selectedClass->id)
                    ->where(function ($query) use ($selectedMeeting) {
                        $query->where('status', 'aktif')
                            ->orWhereHas('attendances', fn ($q) => $q->where('meeting_id', $selectedMeeting->id));
                    })
                    ->get()
                    ->sortBy(fn ($membership) => $membership->student?->nim ?? '')
                    ->values();

                $existingAttendances = $selectedMeeting->attendances()
                    ->with('recordedBy')
                    ->get()
                    ->keyBy('membership_id');
            }

            $recap = $this->attendanceService->buildClassRecap($selectedClass);
        }

        $activeStudentCount = $selectedClass
            ? $selectedClass->memberships()->where('status', 'aktif')->count()
            : 0;

        $presentInSelectedMeeting = $existingAttendances
            ->where('status', 'hadir')
            ->count();

        return view('pengelola.attendances.index', [
            'assignedClasses' => $assignedClasses,
            'selectedClass' => $selectedClass,
            'meetings' => $meetings,
            'selectedMeeting' => $selectedMeeting,
            'memberships' => $memberships,
            'existingAttendances' => $existingAttendances,
            'recap' => $recap,
            'tab' => $tab,
            'stats' => [
                'active_students' => $activeStudentCount,
                'total_meetings' => $meetings->count(),
                'present_count' => $presentInSelectedMeeting,
                'average_percentage' => $recap['average_percentage'],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'meeting_id' => ['required', 'integer', 'exists:meetings,id'],
            'attendances' => ['required', 'array', 'min:1'],
            'attendances.*' => ['required', Rule::in(AttendanceService::ALLOWED_STATUSES)],
        ], [
            'attendances.required' => 'Data presensi mahasiswa tidak boleh kosong.',
            'attendances.*.in' => 'Status kehadiran hanya boleh Hadir, Izin, Sakit, atau Alpa.',
        ]);

        $meeting = Meeting::with('practicumClass')->findOrFail($validated['meeting_id']);

        $this->attendanceService->ensureUserCanManageClass($request->user(), $meeting->practicumClass);

        $savedCount = $this->attendanceService->recordMeetingAttendances(
            $meeting,
            $validated['attendances'],
            $request->user()
        );

        return redirect()
            ->route('pengelola.attendances.index', [
                'class_id' => $meeting->class_id,
                'meeting_id' => $meeting->id,
                'tab' => 'input',
            ])
            ->with('success', "Presensi Pertemuan ke-{$meeting->meeting_number} berhasil disimpan untuk {$savedCount} mahasiswa.");
    }
}