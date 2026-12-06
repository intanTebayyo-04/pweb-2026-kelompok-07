
<?php

use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PracticumClassController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pengelola\MeetingController;
use App\Http\Controllers\Mahasiswa\AttendanceController;
use App\Http\Controllers\Pengelola\AttendanceController as PengelolaAttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('admin/students', StudentController::class)
        ->except(['show', 'destroy'])
        ->names('admin.students');

    Route::patch('/admin/students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])
        ->name('admin.students.toggle-status');

    // Kelas Praktikum (Anggota 4)
    Route::resource('admin/classes', PracticumClassController::class)
        ->parameters(['classes' => 'practicumClass'])
        ->except(['destroy'])
        ->names('admin.classes');

    Route::post('/admin/classes/{practicumClass}/members', [PracticumClassController::class, 'assignStudent'])
        ->name('admin.classes.members.store');

    Route::post('/admin/classes/{practicumClass}/members/{membership}/transfer', [PracticumClassController::class, 'transferStudent'])
        ->name('admin.classes.members.transfer');
});

// Dashboard Pengelola
Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/pengelola/dashboard', function () {
        return view('pengelola.dashboard');
    })->name('pengelola.dashboard');

    // Manajemen Pertemuan Praktikum (Anggota 5)
    Route::resource('pengelola/meetings', MeetingController::class)
        ->names('pengelola.meetings');

    // Halaman Pengelola
    Route::view('/admin/pengelola', 'admin.pengelola.index')
        ->name('pengelola.index');

    // Manajemen Absensi Pengelola
    Route::get('/pengelola/attendances', [PengelolaAttendanceController::class, 'index'])
        ->name('pengelola.attendances.index');

    Route::post('/pengelola/attendances', [PengelolaAttendanceController::class, 'store'])
        ->name('pengelola.attendances.store');
});

// Dashboard Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('mahasiswa.dashboard');

    // Riwayat Absensi Mahasiswa
    Route::get('/mahasiswa/attendances', [AttendanceController::class, 'index'])
        ->name('mahasiswa.attendances.index');
});

require __DIR__.'/grades.php';
