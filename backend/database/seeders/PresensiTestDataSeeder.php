<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassMembership;
use App\Models\Meeting;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PresensiTestDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Data bawaan awal (pengelola uji & 3 kelas PW-UJI)
            $pengelolaUji = User::firstOrCreate(
                ['email' => 'pengelola.uji@presensiq.test'],
                [
                    'name' => 'Pengelola Uji',
                    'password' => 'PresensiQ123!',
                    'role' => 'pengelola',
                ]
            );

            $pengelolaUjiProfile = PengelolaProfile::updateOrCreate(
                ['user_id' => $pengelolaUji->id],
                ['staff_type' => 'asisten_lab']
            );

            $practicumUji = Practicum::updateOrCreate(
                ['code' => 'TI-UJI-001'],
                [
                    'name' => 'Praktikum Pemrograman Web',
                    'description' => 'Data praktikum sementara untuk pengujian PresensiQ.',
                ]
            );

            $periodUji = AcademicPeriod::updateOrCreate([
                'semester' => 'ganjil',
                'academic_year' => '2026/2027',
            ]);

            foreach (['PW-UJI-01', 'PW-UJI-02', 'PW-UJI-03'] as $classCode) {
                PracticumClass::updateOrCreate(
                    [
                        'practicum_id' => $practicumUji->id,
                        'academic_period_id' => $periodUji->id,
                        'class_code' => $classCode,
                    ],
                    ['lecturer_id' => $pengelolaUjiProfile->id]
                );
            }

            // 2. Akun Admin (password disamakan dengan GradingDemoSeeder)
            $adminUser = User::firstOrCreate(
                ['email' => 'admin@presensiq.test'],
                [
                    'name' => 'Admin PresensiQ',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                ]
            );

            // 3. Pengelola (2 Dosen)
            $dosen1User = User::firstOrCreate(
                ['email' => 'dosen1@presensiq.test'],
                [
                    'name' => 'Dr. Budi Santoso, M.Kom.',
                    'password' => Hash::make('password'),
                    'role' => 'pengelola',
                ]
            );
            $dosen1Profile = PengelolaProfile::updateOrCreate(
                ['user_id' => $dosen1User->id],
                ['staff_type' => 'dosen']
            );

            $dosen2User = User::firstOrCreate(
                ['email' => 'dosen2@presensiq.test'],
                [
                    'name' => 'Dr. Siti Aminah, M.T.',
                    'password' => Hash::make('password'),
                    'role' => 'pengelola',
                ]
            );
            $dosen2Profile = PengelolaProfile::updateOrCreate(
                ['user_id' => $dosen2User->id],
                ['staff_type' => 'dosen']
            );

            // 4. Periode Akademik, Praktikum & Kelas
            $period = AcademicPeriod::firstOrCreate([
                'semester' => 'genap',
                'academic_year' => '2025/2026',
            ]);

            $practicumWeb = Practicum::updateOrCreate(
                ['code' => 'IF2104'],
                [
                    'name' => 'Praktikum Pemrograman Web',
                    'description' => 'Praktikum pengembangan aplikasi web berbasis Laravel.',
                ]
            );

            $practicumDb = Practicum::updateOrCreate(
                ['code' => 'IF2201'],
                [
                    'name' => 'Praktikum Basis Data',
                    'description' => 'Praktikum perancangan basis data relasional dan SQL.',
                ]
            );

            $webClassA = PracticumClass::updateOrCreate(
                [
                    'practicum_id' => $practicumWeb->id,
                    'academic_period_id' => $period->id,
                    'class_code' => 'A',
                ],
                ['lecturer_id' => $dosen1Profile->id]
            );

            $webClassB = PracticumClass::updateOrCreate(
                [
                    'practicum_id' => $practicumWeb->id,
                    'academic_period_id' => $period->id,
                    'class_code' => 'B',
                ],
                ['lecturer_id' => $dosen1Profile->id]
            );

            $dbClassA = PracticumClass::updateOrCreate(
                [
                    'practicum_id' => $practicumDb->id,
                    'academic_period_id' => $period->id,
                    'class_code' => 'A',
                ],
                ['lecturer_id' => $dosen2Profile->id]
            );

            // 5. 12 Mahasiswa & Keanggotaan Kelas
            $studentsData = [
                ['email' => 'mhs1@presensiq.test',  'name' => 'Andi Pratama',    'nim' => '24060122120001', 'prodi' => 'Informatika'],
                ['email' => 'mhs2@presensiq.test',  'name' => 'Siti Nurhaliza',  'nim' => '24060122120002', 'prodi' => 'Informatika'],
                ['email' => 'mhs3@presensiq.test',  'name' => 'Dimas Saputra',   'nim' => '24060122130003', 'prodi' => 'Informatika'],
                ['email' => 'mhs4@presensiq.test',  'name' => 'Nadia Putri',     'nim' => '24060122130004', 'prodi' => 'Informatika'],
                ['email' => 'mhs5@presensiq.test',  'name' => 'Rizky Ramadhan',  'nim' => '24060122140005', 'prodi' => 'Informatika'],
                ['email' => 'mhs6@presensiq.test',  'name' => 'Aulia Azzahra',   'nim' => '24060122140006', 'prodi' => 'Informatika'],
                ['email' => 'mhs7@presensiq.test',  'name' => 'Bagas Prakoso',   'nim' => '24060122140007', 'prodi' => 'Informatika'],
                ['email' => 'mhs8@presensiq.test',  'name' => 'Clarissa Wijaya', 'nim' => '24060122140008', 'prodi' => 'Informatika'],
                ['email' => 'mhs9@presensiq.test',  'name' => 'Farhan Akbar',    'nim' => '24060122140009', 'prodi' => 'Informatika'],
                ['email' => 'mhs10@presensiq.test', 'name' => 'Gita Permata',    'nim' => '24060122140010', 'prodi' => 'Informatika'],
                ['email' => 'mhs11@presensiq.test', 'name' => 'Hendra Gunawan',  'nim' => '24060122140011', 'prodi' => 'Informatika'],
                ['email' => 'mhs12@presensiq.test', 'name' => 'Intan Sari',      'nim' => '24060122140012', 'prodi' => 'Informatika'],
            ];

            $profiles = [];
            foreach ($studentsData as $item) {
                $user = User::firstOrCreate(
                    ['email' => $item['email']],
                    [
                        'name' => $item['name'],
                        'password' => Hash::make('password'),
                        'role' => 'mahasiswa',
                    ]
                );

                $profiles[] = StudentProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nim' => $item['nim'],
                        'full_name' => $item['name'],
                        'program_studi' => $item['prodi'],
                        'status' => 'aktif',
                    ]
                );
            }

            $enroll = function (PracticumClass $class, array $studentIndexes) use ($profiles, $adminUser) {
                $memberships = [];
                foreach ($studentIndexes as $idx) {
                    $memberships[] = ClassMembership::updateOrCreate(
                        ['class_id' => $class->id, 'student_id' => $profiles[$idx]->id],
                        ['assigned_by' => $adminUser->id, 'status' => 'aktif']
                    );
                }

                return $memberships;
            };

            $membersWebA = $enroll($webClassA, [0, 1, 2, 3, 4, 5]);
            $membersWebB = $enroll($webClassB, [6, 7, 8, 9, 10, 11]);
            $membersDbA  = $enroll($dbClassA, [0, 1, 2, 6, 7, 8]);

            // 6. 5 Pertemuan per Kelas (Pertemuan 1-4 terisi, Pertemuan 5 kosong siap diuji)
            $seedFiveMeetings = function (
                PracticumClass $class,
                array $memberships,
                array $topics,
                User $recorder
            ) {
                $statusMatrix = [
                    ['hadir', 'hadir', 'izin', 'hadir', 'hadir', 'sakit'],
                    ['hadir', 'sakit', 'hadir', 'alpa', 'hadir', 'hadir'],
                    ['hadir', 'hadir', 'hadir', 'izin', 'alpa', 'hadir'],
                    ['izin', 'hadir', 'alpa', 'hadir', 'hadir', 'hadir'],
                ];

                for ($num = 1; $num <= 5; $num++) {
                    $meeting = Meeting::updateOrCreate(
                        ['class_id' => $class->id, 'meeting_number' => $num],
                        [
                            'meeting_date' => now()->subWeeks(5 - $num)->toDateString(),
                            'topic' => $topics[$num - 1],
                        ]
                    );

                    if ($num <= 4) {
                        foreach ($memberships as $mIdx => $membership) {
                            Attendance::updateOrCreate(
                                ['meeting_id' => $meeting->id, 'membership_id' => $membership->id],
                                [
                                    'status' => $statusMatrix[$num - 1][$mIdx],
                                    'recorded_by' => $recorder->id,
                                ]
                            );
                        }
                    }
                }
            };

            $webTopics = [
                'Instalasi Laravel & Struktur Direktori MVC',
                'Routing, Controller & Blade Templating',
                'Migrasi Database & Eloquent ORM',
                'Validasi Form, Request & Service Layer',
                'Autentikasi, Middleware & Pengujian Fitur',
            ];

            $dbTopics = [
                'Konsep Basis Data & Entity Relationship Diagram',
                'Transformasi ERD ke Skema Relasional',
                'Normalisasi Tabel (1NF, 2NF, 3NF)',
                'Data Definition & Manipulation Language (SQL)',
                'Join Kompleks, Subquery & Indexing',
            ];

            $seedFiveMeetings($webClassA, $membersWebA, $webTopics, $dosen1User);
            $seedFiveMeetings($webClassB, $membersWebB, $webTopics, $dosen1User);
            $seedFiveMeetings($dbClassA, $membersDbA, $dbTopics, $dosen2User);
        });

        $this->command?->info('Data pengujian PresensiQ berhasil dibuat.');
        $this->command?->line('- Admin      : admin@presensiq.test / password123');
        $this->command?->line('- Pengelola  : pengelola.uji@presensiq.test / PresensiQ123!');
        $this->command?->line('- Dosen      : dosen1@presensiq.test & dosen2@presensiq.test / password');
        $this->command?->line('- Mahasiswa  : mhs1@presensiq.test s.d. mhs12@presensiq.test / password');
    }
}