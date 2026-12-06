<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pengelola\Concerns\AuthorizesAssignedClass;
use App\Models\GradeComponent;
use App\Models\PracticumClass;
use App\Services\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GradeComponentController extends Controller
{
    use AuthorizesAssignedClass;

    public function store(Request $request, PracticumClass $practicumClass, GradeCalculator $calculator)
    {
        $this->authorizeClass($practicumClass);

        $validated = $this->validated($request, $practicumClass);
        $this->ensureWeightFits($practicumClass, (float) $validated['weight']);

        DB::transaction(function () use ($validated, $practicumClass, $calculator) {
            GradeComponent::create([
                'class_id' => $practicumClass->id,
                'name' => $validated['name'],
                'weight' => $validated['weight'],
            ]);

            $calculator->syncClass($practicumClass, (int) auth()->id());
        });

        return $this->back($practicumClass, 'Komponen penilaian berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        PracticumClass $practicumClass,
        GradeComponent $gradeComponent,
        GradeCalculator $calculator
    ) {
        $this->authorizeClass($practicumClass);
        abort_unless((int) $gradeComponent->class_id === (int) $practicumClass->id, 404);

        $validated = $this->validated($request, $practicumClass, $gradeComponent);
        $this->ensureWeightFits($practicumClass, (float) $validated['weight'], $gradeComponent);

        DB::transaction(function () use ($validated, $gradeComponent, $practicumClass, $calculator) {
            $gradeComponent->update([
                'name' => $validated['name'],
                'weight' => $validated['weight'],
            ]);

            $calculator->syncClass($practicumClass, (int) auth()->id());
        });

        return $this->back($practicumClass, 'Komponen penilaian berhasil diperbarui. Nilai akhir dihitung ulang.');
    }

    public function destroy(
        PracticumClass $practicumClass,
        GradeComponent $gradeComponent,
        GradeCalculator $calculator
    ) {
        $this->authorizeClass($practicumClass);
        abort_unless((int) $gradeComponent->class_id === (int) $practicumClass->id, 404);

        if ($gradeComponent->scores()->exists()) {
            return redirect()
                ->route('pengelola.grades.show', $practicumClass)
                ->with('error', 'Komponen yang sudah memiliki nilai tidak dapat dihapus.');
        }

        DB::transaction(function () use ($gradeComponent, $practicumClass, $calculator) {
            $gradeComponent->delete();

            $calculator->syncClass($practicumClass, (int) auth()->id());
        });

        return $this->back($practicumClass, 'Komponen penilaian berhasil dihapus.');
    }

    private function validated(Request $request, PracticumClass $class, ?GradeComponent $component = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('grade_components', 'name')
                    ->where('class_id', $class->id)
                    ->ignore($component?->id),
            ],
            'weight' => ['required', 'numeric', 'between:0.01,100', 'decimal:0,2'],
        ], [
            'name.unique' => 'Nama komponen sudah dipakai pada kelas ini.',
            'weight.between' => 'Bobot harus antara 0,01 dan 100.',
            'weight.decimal' => 'Bobot maksimal 2 angka di belakang koma.',
        ]);
    }

    private function ensureWeightFits(PracticumClass $class, float $weight, ?GradeComponent $except = null): void
    {
        $others = (float) GradeComponent::where('class_id', $class->id)
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->sum('weight');

        if (round($others + $weight, 2) > 100.0) {
            $remaining = max(0, round(100 - $others, 2));

            throw ValidationException::withMessages([
                'weight' => 'Total bobot melebihi 100%. Sisa bobot yang tersedia: ' . $remaining . '%.',
            ]);
        }
    }

    private function back(PracticumClass $class, string $message)
    {
        return redirect()
            ->route('pengelola.grades.show', $class)
            ->with('success', $message);
    }
}
