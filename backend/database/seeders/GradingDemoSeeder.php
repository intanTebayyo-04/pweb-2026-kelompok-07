<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\ClassMembership;
use App\Models\GradeComponent;
use App\Models\GradeComponentScore;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\GradeCalculator;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk mencoba modul Penilaian.
 * Jalankan: php artisan db:seed --class=GradingDemoSeeder
 * Semua akun berpassword: password123
 */
class GradingDemoSeeder extends Seeder
{
    public function run(GradeCalculator $calculator): void
    {
        $admin = $this->user('admin@presensiq.test', 'Admin PresensiQ', 'admin');

        $dosen = PengelolaProfile::firstOrCreate(
            ['user_id' => $this->user('dosen@presensiq.test', 'Dosen Demo', 'pengelola')->id],
            ['staff_type' => 'dosen']
        );

        $asisten = PengelolaProfile::firstOrCreate(
            ['user_id' => $this->user('asisten@presensiq.test', 'Asisten Lab Demo', 'pengelola')->id],
            ['staff_type' => 'asisten_lab']
        );

        $practicum = Practicum::firstOrCreate(
            ['code' => 'PRK-WEB'],
            ['name' => 'Pemrograman Web']
        );

        $period = AcademicPeriod::firstOrCreate([
            'semester' => 'ganjil',
            'academic_year' => '2026/2027',
        ]);

        $class = PracticumClass::firstOrCreate(
            [
                'practicum_id' => $practicum->id,
                'academic_period_id' => $period->id,
                'class_code' => 'A',
            ],
            ['lecturer_id' => $dosen->id]
        );

        $class->assistants()->syncWithoutDetaching([$asisten->id]);

        $components = collect([
            ['Pretest', 20],
            ['Praktik', 50],
            ['Laporan', 30],
        ])->map(fn ($item) => GradeComponent::firstOrCreate(
            ['class_id' => $class->id, 'name' => $item[0]],
            ['weight' => $item[1]]
        ));

        $sampleScores = [
            1 => [85, 90, 80],
            2 => [60, 55, 70],
            3 => [70, 75, 65],
        ];

        for ($i = 1; $i <= 5; $i++) {
            $user = $this->user("mahasiswa{$i}@presensiq.test", "Mahasiswa Demo {$i}", 'mahasiswa');

            $student = StudentProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => 'D12124010' . $i,
                    'full_name' => "Mahasiswa Demo {$i}",
                    'program_studi' => 'Teknik Informatika',
                    'status' => 'aktif',
                ]
            );

            $membership = ClassMembership::firstOrCreate(
                ['class_id' => $class->id, 'student_id' => $student->id],
                ['assigned_by' => $admin->id, 'status' => 'aktif']
            );

            if (isset($sampleScores[$i])) {
                foreach ($components->values() as $index => $component) {
                    GradeComponentScore::updateOrCreate(
                        ['component_id' => $component->id, 'membership_id' => $membership->id],
                        ['score' => $sampleScores[$i][$index], 'graded_by' => $dosen->user_id]
                    );
                }

                $calculator->syncMembership($membership, (int) $dosen->user_id);
            }
        }

        $this->command?->info('Data demo siap. Login dengan password: password123');
        $this->command?->line('Pengelola : dosen@presensiq.test / asisten@presensiq.test');
        $this->command?->line('Mahasiswa : mahasiswa1@presensiq.test (sudah ada nilai) ... mahasiswa5@presensiq.test');
    }

    private function user(string $email, string $name, string $role): User
    {
        return User::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => 'password123', 'role' => $role]
        );
    }
}
