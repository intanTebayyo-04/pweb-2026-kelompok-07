<?php

namespace App\Services;

use App\Models\ClassMembership;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Penempatan dan pemindahan mahasiswa antar kelas praktikum.
 *
 * Aturan:
 * - Satu mahasiswa hanya boleh aktif di SATU kelas per praktikum + periode akademik.
 * - Pemindahan tidak menghapus baris lama: status lama menjadi "dipindahkan",
 *   sehingga presensi dan nilai (yang menempel ke class_memberships.id) tetap utuh.
 * - Jika mahasiswa dipindah kembali ke kelas yang pernah ia ikuti, baris lama
 *   diaktifkan lagi (tabel punya unique class_id + student_id).
 */
class ClassMembershipService
{
    public const ACTIVE = 'aktif';
    public const MOVED = 'dipindahkan';

    public function assign(PracticumClass $class, StudentProfile $student, int $adminId): ClassMembership
    {
        return DB::transaction(function () use ($class, $student, $adminId) {
            $student = StudentProfile::whereKey($student->id)->lockForUpdate()->firstOrFail();

            if ($student->status !== 'aktif') {
                throw new DomainException('Mahasiswa nonaktif tidak dapat ditempatkan ke kelas.');
            }

            $current = ClassMembership::with('practicumClass')
                ->where('student_id', $student->id)
                ->where('status', self::ACTIVE)
                ->whereHas('practicumClass', function ($query) use ($class) {
                    $query->where('practicum_id', $class->practicum_id)
                        ->where('academic_period_id', $class->academic_period_id);
                })
                ->first();

            if ($current) {
                throw new DomainException(
                    'Mahasiswa sudah aktif di kelas ' . $current->practicumClass->class_code
                    . ' pada praktikum dan periode yang sama. Gunakan fitur pemindahan.'
                );
            }

            return $this->activateIn($class, $student, $adminId);
        });
    }

    public function transfer(ClassMembership $membership, PracticumClass $target, int $adminId): ClassMembership
    {
        return DB::transaction(function () use ($membership, $target, $adminId) {
            $membership = ClassMembership::with('practicumClass')
                ->whereKey($membership->id)
                ->lockForUpdate()
                ->firstOrFail();

            $source = $membership->practicumClass;

            if ($membership->status !== self::ACTIVE) {
                throw new DomainException('Hanya mahasiswa dengan status aktif yang dapat dipindahkan.');
            }

            if ((int) $source->id === (int) $target->id) {
                throw new DomainException('Kelas tujuan harus berbeda dari kelas asal.');
            }

            if (
                (int) $source->practicum_id !== (int) $target->practicum_id
                || (int) $source->academic_period_id !== (int) $target->academic_period_id
            ) {
                throw new DomainException('Pemindahan hanya dapat dilakukan ke kelas pada praktikum dan periode yang sama.');
            }

            $student = StudentProfile::findOrFail($membership->student_id);

            $membership->update(['status' => self::MOVED]);

            return $this->activateIn($target, $student, $adminId);
        });
    }

    private function activateIn(PracticumClass $class, StudentProfile $student, int $adminId): ClassMembership
    {
        $existing = ClassMembership::where('class_id', $class->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            $existing->update([
                'status' => self::ACTIVE,
                'assigned_by' => $adminId,
            ]);

            return $existing;
        }

        return ClassMembership::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'assigned_by' => $adminId,
            'status' => self::ACTIVE,
        ]);
    }
}
