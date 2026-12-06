<?php

namespace App\Services;

use App\Models\ClassMembership;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\GradeComponentScore;
use App\Models\PracticumClass;

/**
 * Perhitungan nilai akhir praktikum.
 *
 * Aturan:
 * - Setiap kelas punya komponen penilaian dengan bobot (persen).
 * - Nilai akhir = jumlah (nilai komponen x bobot / 100), dibulatkan 2 desimal.
 * - Nilai akhir HANYA diterbitkan (baris di tabel grades) jika total bobot
 *   tepat 100 DAN semua komponen sudah punya nilai. Jika tidak, baris nilai
 *   akhir dihapus agar tidak ada nilai akhir yang menyesatkan.
 * - Lulus jika nilai akhir >= config('grading.passing_score').
 */
class GradeCalculator
{
    public const TOTAL_WEIGHT = 100.0;

    /**
     * @param  array<int, float>  $weights  [component_id => bobot]
     * @param  array<int, float|null>  $scores  [component_id => nilai]
     */
    public function finalScore(array $weights, array $scores): ?float
    {
        if ($weights === []) {
            return null;
        }

        if (abs(array_sum($weights) - self::TOTAL_WEIGHT) > 0.005) {
            return null;
        }

        $total = 0.0;

        foreach ($weights as $componentId => $weight) {
            if (!array_key_exists($componentId, $scores) || $scores[$componentId] === null) {
                return null;
            }

            $total += (float) $scores[$componentId] * (float) $weight / 100;
        }

        return round($total, 2);
    }

    public function passingScore(): float
    {
        return (float) config('grading.passing_score', 60);
    }

    public function resultFor(float $score): string
    {
        return $score >= $this->passingScore() ? 'lulus' : 'tidak_lulus';
    }

    public function totalWeight(PracticumClass $class): float
    {
        return round((float) GradeComponent::where('class_id', $class->id)->sum('weight'), 2);
    }

    public function weightsComplete(PracticumClass $class): bool
    {
        return abs($this->totalWeight($class) - self::TOTAL_WEIGHT) <= 0.005;
    }

    /**
     * Hitung ulang nilai akhir satu keanggotaan kelas.
     */
    public function syncMembership(ClassMembership $membership, int $userId): ?Grade
    {
        $weights = GradeComponent::where('class_id', $membership->class_id)
            ->pluck('weight', 'id')
            ->map(fn ($weight) => (float) $weight)
            ->all();

        $scores = GradeComponentScore::where('membership_id', $membership->id)
            ->whereIn('component_id', array_keys($weights))
            ->pluck('score', 'component_id')
            ->map(fn ($score) => (float) $score)
            ->all();

        $final = $this->finalScore($weights, $scores);

        if ($final === null) {
            Grade::where('membership_id', $membership->id)->delete();

            return null;
        }

        return Grade::updateOrCreate(
            ['membership_id' => $membership->id],
            [
                'score' => $final,
                'result' => $this->resultFor($final),
                'graded_by' => $userId,
            ]
        );
    }

    /**
     * Hitung ulang nilai akhir semua anggota kelas (dipakai saat komponen/bobot berubah).
     */
    public function syncClass(PracticumClass $class, int $userId): void
    {
        foreach ($class->memberships()->get() as $membership) {
            $this->syncMembership($membership, $userId);
        }
    }
}
