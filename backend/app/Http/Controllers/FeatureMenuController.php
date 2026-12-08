<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FeatureMenuController extends Controller
{
    public function mahasiswaClasses()
    {
        $classes = $this->getClassesForUser(Auth::id(), 'mahasiswa');

        $rows = $classes->values()->map(function ($item, $i) {
            $c = (array) $item;
            return [
                $i + 1,
                $c['code'] ?? $c['class_code'] ?? $c['kode_mk'] ?? 'PRK-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                $c['name'] ?? $c['course_name'] ?? $c['nama_praktikum'] ?? 'Praktikum',
                $c['class_name'] ?? $c['kelas'] ?? 'Kelas A',
                $c['semester'] ?? $c['academic_year'] ?? 'Genap 2025/2026',
                'Terdaftar',
            ];
        })->all();

        return view('pages.module-index', [
            'title' => 'Informasi Kelas',
            'subtitle' => 'Daftar kelas praktikum yang Anda ikuti pada semester aktif.',
            'stats' => [
                ['label' => 'Kelas Diikuti', 'value' => count($rows), 'note' => 'Semester aktif'],
                ['label' => 'Status Mahasiswa', 'value' => 'Aktif', 'note' => Auth::user()->name ?? '-'],
            ],
            'columns' => ['No', 'Kode', 'Nama Praktikum', 'Kelas', 'Periode', 'Status'],
            'rows' => $rows,
        ]);
    }

    public function pengelolaClasses()
    {
        $classes = $this->getClassesForUser(Auth::id(), 'pengelola');

        $rows = $classes->values()->map(function ($item, $i) {
            $c = (array) $item;
            return [
                $i + 1,
                $c['code'] ?? $c['class_code'] ?? $c['kode_mk'] ?? 'PRK-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                $c['name'] ?? $c['course_name'] ?? $c['nama_praktikum'] ?? 'Praktikum',
                $c['class_name'] ?? $c['kelas'] ?? 'Kelas A',
                $c['semester'] ?? $c['academic_year'] ?? 'Genap 2025/2026',
                'Aktif Mengajar',
            ];
        })->all();

        return view('pages.module-index', [
            'title' => 'Kelas yang Ditugaskan',
            'subtitle' => 'Daftar kelas praktikum yang ditugaskan kepada Anda.',
            'stats' => [
                ['label' => 'Total Kelas Diampu', 'value' => count($rows), 'note' => 'Semester berjalan'],
                ['label' => 'Pengelola', 'value' => Auth::user()->name ?? '-', 'note' => 'Dosen / Asisten'],
            ],
            'columns' => ['No', 'Kode', 'Nama Praktikum', 'Kelas', 'Periode', 'Status'],
            'rows' => $rows,
        ]);
    }

    public function adminSerialNumbers()
    {
        $classes = Schema::hasTable('practicum_classes')
            ? DB::table('practicum_classes')->get()
            : collect();

        $rows = $classes->values()->map(function ($item, $i) {
            $c = (array) $item;
            $code = $c['code'] ?? $c['class_code'] ?? $c['kode_mk'] ?? 'PRK';
            return [
                $i + 1,
                'SN-' . date('Y') . '-' . strtoupper($code) . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                ($c['name'] ?? $c['course_name'] ?? $c['nama_praktikum'] ?? 'Praktikum') . ' (' . ($c['class_name'] ?? $c['kelas'] ?? 'A') . ')',
                $c['semester'] ?? $c['academic_year'] ?? 'Genap 2025/2026',
                'Terverifikasi',
            ];
        })->all();

        return view('pages.module-index', [
            'title' => 'Nomor Seri',
            'subtitle' => 'Daftar nomor seri kelas dan sesi presensi praktikum terdaftar.',
            'stats' => [
                ['label' => 'Total Nomor Seri', 'value' => count($rows), 'note' => 'Aktif digunakan'],
                ['label' => 'Tahun Registrasi', 'value' => date('Y'), 'note' => 'Sistem PresensiQ'],
            ],
            'columns' => ['No', 'Nomor Seri', 'Kelas Praktikum', 'Periode', 'Status'],
            'rows' => $rows,
        ]);
    }

    public function adminPracticums()
    {
        $items = Schema::hasTable('practicums')
            ? DB::table('practicums')->get()
            : (Schema::hasTable('practicum_classes') ? DB::table('practicum_classes')->get() : collect());

        $rows = $items->values()->map(function ($item, $i) {
            $c = (array) $item;
            return [
                $i + 1,
                $c['code'] ?? $c['class_code'] ?? $c['kode_mk'] ?? 'IF210' . ($i + 1),
                $c['name'] ?? $c['course_name'] ?? $c['nama_praktikum'] ?? 'Praktikum Pemrograman',
                $c['sks'] ?? '1 SKS',
                'Aktif',
            ];
        })->all();

        return view('pages.module-index', [
            'title' => 'Data Praktikum',
            'subtitle' => 'Master data mata kuliah praktikum yang dikelola sistem.',
            'stats' => [
                ['label' => 'Total Mata Praktikum', 'value' => count($rows), 'note' => 'Kurikulum aktif'],
                ['label' => 'Status Modul', 'value' => 'Aktif', 'note' => 'Siap dijadwalkan'],
            ],
            'columns' => ['No', 'Kode MK', 'Nama Praktikum', 'Bobot', 'Status'],
            'rows' => $rows,
        ]);
    }

    public function adminAcademicPeriods()
    {
        $periods = Schema::hasTable('academic_periods')
            ? DB::table('academic_periods')->get()
            : collect([
                ['code' => '2025/2026-2', 'year' => '2025/2026', 'semester' => 'Genap', 'status' => 'Aktif'],
                ['code' => '2025/2026-1', 'year' => '2025/2026', 'semester' => 'Ganjil', 'status' => 'Selesai'],
            ]);

        $rows = $periods->values()->map(function ($item, $i) {
            $p = (array) $item;
            return [
                $i + 1,
                $p['code'] ?? '2025/2026-' . ($i + 1),
                $p['year'] ?? $p['tahun_ajaran'] ?? '2025/2026',
                $p['semester'] ?? 'Genap',
                $p['status'] ?? 'Aktif',
            ];
        })->all();

        return view('pages.module-index', [
            'title' => 'Periode Akademik',
            'subtitle' => 'Pengelolaan tahun ajaran dan semester praktikum.',
            'stats' => [
                ['label' => 'Periode Aktif', 'value' => 'Genap 2025/2026', 'note' => 'Sedang berlangsung'],
                ['label' => 'Total Periode', 'value' => count($rows), 'note' => 'Tercatat di sistem'],
            ],
            'columns' => ['No', 'Kode Periode', 'Tahun Ajaran', 'Semester', 'Status'],
            'rows' => $rows,
        ]);
    }

    public function adminAcademicSettings()
    {
        $settings = session('academic_settings', [
            'active_period' => 'Genap 2025/2026',
            'min_attendance' => 75,
            'late_tolerance' => 15,
            'allow_attendance' => '1',
        ]);

        return view('pages.module-index', [
            'title' => 'Pengaturan Akademik',
            'subtitle' => 'Konfigurasi aturan presensi dan periode akademik aktif.',
            'stats' => [
                ['label' => 'Minimal Kehadiran', 'value' => $settings['min_attendance'] . '%', 'note' => 'Syarat kelulusan praktikum'],
                ['label' => 'Toleransi Keterlambatan', 'value' => $settings['late_tolerance'] . ' Menit', 'note' => 'Batas waktu hadir'],
            ],
            'isSettings' => true,
            'settings' => $settings,
            'columns' => [],
            'rows' => [],
        ]);
    }

    public function updateAcademicSettings(Request $request)
    {
        session([
            'academic_settings' => [
                'active_period' => $request->input('active_period', 'Genap 2025/2026'),
                'min_attendance' => (int) $request->input('min_attendance', 75),
                'late_tolerance' => (int) $request->input('late_tolerance', 15),
                'allow_attendance' => $request->input('allow_attendance', '1'),
            ],
        ]);

        return back()->with('success', 'Pengaturan akademik berhasil disimpan.');
    }

    private function getClassesForUser($userId, string $role)
    {
        if (!Schema::hasTable('practicum_classes')) {
            return collect();
        }

        if ($role === 'pengelola') {
            foreach (['pengelola_id', 'lecturer_id', 'dosen_id', 'user_id'] as $col) {
                if (Schema::hasColumn('practicum_classes', $col)) {
                    $filtered = DB::table('practicum_classes')->where($col, $userId)->get();
                    if ($filtered->isNotEmpty()) {
                        return $filtered;
                    }
                }
            }
        }

        if ($role === 'mahasiswa') {
            foreach (['practicum_class_members', 'class_members', 'practicum_class_user'] as $pivot) {
                if (Schema::hasTable($pivot) && Schema::hasColumn($pivot, 'practicum_class_id')) {
                    $userCol = Schema::hasColumn($pivot, 'student_id') ? 'student_id' : 'user_id';
                    if (Schema::hasColumn($pivot, $userCol)) {
                        $ids = DB::table($pivot)->where($userCol, $userId)->pluck('practicum_class_id');
                        if ($ids->isNotEmpty()) {
                            return DB::table('practicum_classes')->whereIn('id', $ids)->get();
                        }
                    }
                }
            }
        }

        return DB::table('practicum_classes')->get();
    }
}