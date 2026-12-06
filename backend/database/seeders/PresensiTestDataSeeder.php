<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\AcademicPeriod;
use App\Models\PracticumClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresensiTestDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Membuat akun pengelola pengujian jika belum tersedia
            $user = User::firstOrCreate(
                ['email' => 'pengelola.uji@presensiq.test'],
                [
                    'name' => 'Pengelola Uji',
                    'password' => 'PresensiQ123!',
                    'role' => 'pengelola',
                ]
            );

            // Membuat profil pengelola
            $profile = PengelolaProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['staff_type' => 'asisten_lab']
            );

            // Membuat praktikum
            $practicum = Practicum::updateOrCreate(
                ['code' => 'TI-UJI-001'],
                [
                    'name' => 'Praktikum Pemrograman Web',
                    'description' => 'Data praktikum sementara untuk pengujian PresensiQ.',
                ]
            );

            // Membuat periode akademik
            $period = AcademicPeriod::updateOrCreate(
                [
                    'semester' => 'ganjil',
                    'academic_year' => '2026/2027',
                ]
            );

            // Membuat tiga kelas pengujian
            $classCodes = [
                'PW-UJI-01',
                'PW-UJI-02',
                'PW-UJI-03',
            ];

            foreach ($classCodes as $classCode) {
                PracticumClass::updateOrCreate(
                    [
                        'practicum_id' => $practicum->id,
                        'academic_period_id' => $period->id,
                        'class_code' => $classCode,
                    ],
                    [
                        'lecturer_id' => $profile->id,
                    ]
                );
            }
        });

        $this->command->info('Data pengujian PresensiQ berhasil dibuat.');
        $this->command->info('Tiga kelas: PW-UJI-01, PW-UJI-02, PW-UJI-03.');
    }
}
