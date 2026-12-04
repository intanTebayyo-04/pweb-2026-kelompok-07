<?php

namespace App\Services;

use App\Models\SerialNumber;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SerialNumberGenerator
{
    public function generate(StudentProfile $student, int $adminId): SerialNumber
    {
        return DB::transaction(function () use ($student, $adminId) {
            $lockedStudent = StudentProfile::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $existing = SerialNumber::where('student_id', $lockedStudent->id)
                ->first();

            if ($existing) {
                throw new RuntimeException(
                    'Mahasiswa ini sudah memiliki nomor seri.'
                );
            }

            $year = now()->year;
            $prefix = 'PRS-' . $year . '-';

            $lastNumber = SerialNumber::where('serial_number', 'like', $prefix . '%')
                ->orderByDesc('serial_number')
                ->value('serial_number');

            $initialSequence = $lastNumber
                ? (int) substr($lastNumber, -4)
                : 0;

            DB::table('serial_number_counters')->insertOrIgnore([
                'year' => $year,
                'last_sequence' => $initialSequence,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $counter = DB::table('serial_number_counters')
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            if (!$counter) {
                throw new RuntimeException(
                    'Penghitung nomor seri gagal dibuat.'
                );
            }

            $nextSequence = $counter->last_sequence + 1;

            if ($nextSequence > 9999) {
                throw new RuntimeException(
                    'Nomor seri untuk tahun ini sudah mencapai batas.'
                );
            }

            DB::table('serial_number_counters')
                ->where('year', $year)
                ->update([
                    'last_sequence' => $nextSequence,
                    'updated_at' => now(),
                ]);

            $serialNumber = $prefix . str_pad(
                (string) $nextSequence,
                4,
                '0',
                STR_PAD_LEFT
            );

            return SerialNumber::create([
                'student_id' => $lockedStudent->id,
                'serial_number' => $serialNumber,
                'issued_by' => $adminId,
                'issued_at' => now(),
            ]);
        }, 5);
    }
}