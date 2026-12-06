<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pengelola\Concerns\AuthorizesAssignedClass;
use App\Models\ClassMembership;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\GradeComponentScore;
use App\Models\PracticumClass;
use App\Services\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    use AuthorizesAssignedClass;

    public function index()
    {
        $classes = $this->assignedClasses()
            ->with(['practicum', 'academicPeriod'])
            ->withCount([
                'memberships as active_members_count' => fn ($query) => $query->where('status', 'aktif'),
            ])
            ->orderByDesc('id')
            ->get();

        $classIds = $classes->pluck('id');

        $componentStats = GradeComponent::whereIn('class_id', $classIds)
            ->selectRaw('class_id, COUNT(*) as total, SUM(weight) as total_weight')
            ->groupBy('class_id')
            ->get()
            ->keyBy('class_id');

        $gradedCounts = Grade::query()
            ->join('class_memberships', 'grades.membership_id', '=', 'class_memberships.id')
            ->whereIn('class_memberships.class_id', $classIds)
            ->where('class_memberships.status', 'aktif')
            ->selectRaw('class_memberships.class_id as class_id, COUNT(*) as total')
            ->groupBy('class_memberships.class_id')
            ->pluck('total', 'class_id');

        return view('pengelola.grades.index', compact('classes', 'componentStats', 'gradedCounts'));
    }

    public function show(PracticumClass $practicumClass, GradeCalculator $calculator)
    {
        $this->authorizeClass($practicumClass);

        $practicumClass->load(['practicum', 'academicPeriod', 'lecturer.user']);

        $components = GradeComponent::where('class_id', $practicumClass->id)
            ->orderBy('id')
            ->get();

        $memberships = $practicumClass->memberships()
            ->with(['student', 'grade'])
            ->where('status', 'aktif')
            ->get()
            ->sortBy(fn ($membership) => $membership->student->full_name)
            ->values();

        $scores = GradeComponentScore::whereIn('membership_id', $memberships->pluck('id'))
            ->get()
            ->groupBy('membership_id')
            ->map(fn ($rows) => $rows->keyBy('component_id'));

        $graded = $memberships->filter(fn ($membership) => $membership->grade !== null);

        $stats = [
            'members' => $memberships->count(),
            'graded' => $graded->count(),
            'passed' => $graded->where('grade.result', 'lulus')->count(),
            'average' => $graded->isEmpty()
                ? null
                : round($graded->avg(fn ($membership) => (float) $membership->grade->score), 2),
        ];

        return view('pengelola.grades.show', [
            'practicumClass' => $practicumClass,
            'components' => $components,
            'memberships' => $memberships,
            'scores' => $scores,
            'stats' => $stats,
            'totalWeight' => $calculator->totalWeight($practicumClass),
            'passingScore' => $calculator->passingScore(),
        ]);
    }

    public function saveScores(Request $request, PracticumClass $practicumClass, GradeCalculator $calculator)
    {
        $this->authorizeClass($practicumClass);

        $validated = $request->validate([
            'scores' => ['nullable', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['nullable', 'numeric', 'between:0,100', 'decimal:0,2'],
        ], [
            'scores.*.*.numeric' => 'Nilai harus berupa angka.',
            'scores.*.*.between' => 'Nilai harus antara 0 dan 100.',
            'scores.*.*.decimal' => 'Nilai maksimal 2 angka di belakang koma.',
        ]);

        $input = $validated['scores'] ?? [];

        $componentIds = GradeComponent::where('class_id', $practicumClass->id)->pluck('id')->all();
        $membershipIds = $practicumClass->memberships()->where('status', 'aktif')->pluck('id')->all();

        // Tolak data yang tidak termasuk kelas ini (mencegah manipulasi form).
        foreach ($input as $membershipId => $row) {
            if (!in_array((int) $membershipId, $membershipIds, true)) {
                throw ValidationException::withMessages(['scores' => 'Terdapat mahasiswa yang bukan anggota aktif kelas ini.']);
            }

            foreach (array_keys($row) as $componentId) {
                if (!in_array((int) $componentId, $componentIds, true)) {
                    throw ValidationException::withMessages(['scores' => 'Terdapat komponen yang bukan milik kelas ini.']);
                }
            }
        }

        $userId = (int) auth()->id();

        DB::transaction(function () use ($input, $userId, $calculator) {
            foreach ($input as $membershipId => $row) {
                foreach ($row as $componentId => $value) {
                    if ($value === null || $value === '') {
                        GradeComponentScore::where('component_id', (int) $componentId)
                            ->where('membership_id', (int) $membershipId)
                            ->delete();

                        continue;
                    }

                    GradeComponentScore::updateOrCreate(
                        [
                            'component_id' => (int) $componentId,
                            'membership_id' => (int) $membershipId,
                        ],
                        [
                            'score' => $value,
                            'graded_by' => $userId,
                        ]
                    );
                }
            }

            ClassMembership::whereIn('id', array_keys($input))
                ->get()
                ->each(fn ($membership) => $calculator->syncMembership($membership, $userId));
        });

        return redirect()
            ->route('pengelola.grades.show', $practicumClass)
            ->with('success', 'Nilai berhasil disimpan dan nilai akhir dihitung ulang.');
    }
}
