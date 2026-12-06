<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\ClassMembership;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use App\Services\ClassMembershipService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PracticumClassController extends Controller
{
    public function index(Request $request)
    {
        $classes = PracticumClass::with(['practicum', 'academicPeriod', 'lecturer.user'])
            ->withCount([
                'memberships as active_members_count' => fn ($query) => $query->where('status', 'aktif'),
            ])
            ->when($request->filled('practicum_id'), fn ($query) => $query->where('practicum_id', $request->integer('practicum_id')))
            ->when($request->filled('academic_period_id'), fn ($query) => $query->where('academic_period_id', $request->integer('academic_period_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.classes.index', [
            'classes' => $classes,
            'practicums' => Practicum::orderBy('name')->get(),
            'periods' => AcademicPeriod::orderByDesc('academic_year')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.classes.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $class = DB::transaction(function () use ($validated) {
            $class = PracticumClass::create([
                'practicum_id' => $validated['practicum_id'],
                'academic_period_id' => $validated['academic_period_id'],
                'lecturer_id' => $validated['lecturer_id'],
                'class_code' => $validated['class_code'],
            ]);

            $class->assistants()->sync($validated['assistants'] ?? []);

            return $class;
        });

        return redirect()
            ->route('admin.classes.show', $class)
            ->with('success', 'Kelas praktikum berhasil dibuat.');
    }

    public function show(PracticumClass $practicumClass)
    {
        $practicumClass->load(['practicum', 'academicPeriod', 'lecturer.user', 'assistants.user']);

        $activeMemberships = $practicumClass->memberships()
            ->with('student')
            ->where('status', ClassMembershipService::ACTIVE)
            ->get()
            ->sortBy(fn ($membership) => $membership->student->full_name)
            ->values();

        $historyMemberships = $practicumClass->memberships()
            ->with('student')
            ->where('status', '!=', ClassMembershipService::ACTIVE)
            ->latest('updated_at')
            ->get();

        $availableStudents = StudentProfile::where('status', 'aktif')
            ->whereDoesntHave('classMemberships', function ($query) use ($practicumClass) {
                $query->where('status', ClassMembershipService::ACTIVE)
                    ->whereHas('practicumClass', function ($class) use ($practicumClass) {
                        $class->where('practicum_id', $practicumClass->practicum_id)
                            ->where('academic_period_id', $practicumClass->academic_period_id);
                    });
            })
            ->orderBy('full_name')
            ->get();

        $transferTargets = PracticumClass::where('practicum_id', $practicumClass->practicum_id)
            ->where('academic_period_id', $practicumClass->academic_period_id)
            ->where('id', '!=', $practicumClass->id)
            ->orderBy('class_code')
            ->get();

        return view('admin.classes.show', compact(
            'practicumClass',
            'activeMemberships',
            'historyMemberships',
            'availableStudents',
            'transferTargets'
        ));
    }

    public function edit(PracticumClass $practicumClass)
    {
        $practicumClass->load('assistants');

        return view('admin.classes.edit', array_merge(
            $this->formData(),
            [
                'practicumClass' => $practicumClass,
                'locked' => $practicumClass->memberships()->exists(),
            ]
        ));
    }

    public function update(Request $request, PracticumClass $practicumClass)
    {
        // Praktikum dan periode dikunci jika kelas sudah punya riwayat anggota,
        // supaya aturan "satu kelas aktif per praktikum + periode" tidak rusak.
        if ($practicumClass->memberships()->exists()) {
            $request->merge([
                'practicum_id' => $practicumClass->practicum_id,
                'academic_period_id' => $practicumClass->academic_period_id,
            ]);
        }

        $validated = $this->validated($request, $practicumClass);

        DB::transaction(function () use ($validated, $practicumClass) {
            $practicumClass->update([
                'practicum_id' => $validated['practicum_id'],
                'academic_period_id' => $validated['academic_period_id'],
                'lecturer_id' => $validated['lecturer_id'],
                'class_code' => $validated['class_code'],
            ]);

            $practicumClass->assistants()->sync($validated['assistants'] ?? []);
        });

        return redirect()
            ->route('admin.classes.show', $practicumClass)
            ->with('success', 'Kelas praktikum berhasil diperbarui.');
    }

    public function assignStudent(
        Request $request,
        PracticumClass $practicumClass,
        ClassMembershipService $service
    ) {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'exists:student_profiles,id'],
        ]);

        try {
            $service->assign(
                $practicumClass,
                StudentProfile::findOrFail($validated['student_id']),
                (int) auth()->id()
            );
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.classes.show', $practicumClass)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.classes.show', $practicumClass)
            ->with('success', 'Mahasiswa berhasil ditempatkan ke kelas.');
    }

    public function transferStudent(
        Request $request,
        PracticumClass $practicumClass,
        ClassMembership $membership,
        ClassMembershipService $service
    ) {
        abort_unless((int) $membership->class_id === (int) $practicumClass->id, 404);

        $validated = $request->validate([
            'target_class_id' => ['required', 'integer', 'exists:classes,id'],
        ]);

        try {
            $service->transfer(
                $membership,
                PracticumClass::findOrFail($validated['target_class_id']),
                (int) auth()->id()
            );
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.classes.show', $practicumClass)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.classes.show', $practicumClass)
            ->with('success', 'Mahasiswa berhasil dipindahkan. Riwayat kelas sebelumnya tetap tersimpan.');
    }

    private function formData(): array
    {
        return [
            'practicums' => Practicum::orderBy('name')->get(),
            'periods' => AcademicPeriod::orderByDesc('academic_year')->get(),
            'lecturers' => PengelolaProfile::with('user')
                ->where('staff_type', 'dosen')
                ->get()
                ->sortBy(fn ($profile) => $profile->user?->name)
                ->values(),
            'assistantOptions' => PengelolaProfile::with('user')
                ->where('staff_type', 'asisten_lab')
                ->get()
                ->sortBy(fn ($profile) => $profile->user?->name)
                ->values(),
            'practicumClass' => null,
            'locked' => false,
        ];
    }

    private function validated(Request $request, ?PracticumClass $class = null): array
    {
        return $request->validate([
            'practicum_id' => ['required', 'integer', 'exists:practicums,id'],
            'academic_period_id' => ['required', 'integer', 'exists:academic_periods,id'],
            'lecturer_id' => [
                'required',
                'integer',
                Rule::exists('pengelola_profiles', 'id')->where('staff_type', 'dosen'),
            ],
            'class_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('classes', 'class_code')
                    ->where(fn ($query) => $query
                        ->where('practicum_id', $request->input('practicum_id'))
                        ->where('academic_period_id', $request->input('academic_period_id')))
                    ->ignore($class?->id),
            ],
            'assistants' => ['nullable', 'array'],
            'assistants.*' => [
                'integer',
                'distinct',
                Rule::exists('pengelola_profiles', 'id')->where('staff_type', 'asisten_lab'),
            ],
        ], [
            'class_code.unique' => 'Kode kelas sudah dipakai pada praktikum dan periode yang sama.',
            'lecturer_id.exists' => 'Dosen yang dipilih tidak valid.',
            'assistants.*.exists' => 'Asisten yang dipilih tidak valid.',
        ]);
    }
}
