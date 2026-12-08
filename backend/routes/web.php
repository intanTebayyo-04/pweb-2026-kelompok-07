<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PracticumClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FeatureMenuController;
use App\Http\Controllers\Mahasiswa\AttendanceController;
use App\Http\Controllers\Pengelola\AttendanceController as PengelolaAttendanceController;
use App\Http\Controllers\Pengelola\MeetingController;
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

    // Data Pengelola (memakai view bawaan admin.pengelola.index)
    Route::view('/admin/pengelola', 'admin.pengelola.index')
        ->name('admin.pengelola.index');

    // Kelas Praktikum (Anggota 4)
    Route::resource('admin/classes', PracticumClassController::class)
        ->parameters(['classes' => 'practicumClass'])
        ->except(['destroy'])
        ->names('admin.classes');

    Route::post('/admin/classes/{practicumClass}/members', [PracticumClassController::class, 'assignStudent'])
        ->name('admin.classes.members.store');

    Route::post('/admin/classes/{practicumClass}/members/{membership}/transfer', [PracticumClassController::class, 'transferStudent'])
        ->name('admin.classes.members.transfer');

    // Menu Tambahan Admin
    Route::get('/admin/serial-numbers', [FeatureMenuController::class, 'adminSerialNumbers'])
        ->name('admin.serial-numbers.index');
    Route::get('/admin/practicums', [FeatureMenuController::class, 'adminPracticums'])
        ->name('admin.practicums.index');
    Route::get('/admin/academic-periods', [FeatureMenuController::class, 'adminAcademicPeriods'])
        ->name('admin.academic-periods.index');
    Route::get('/admin/settings', [FeatureMenuController::class, 'adminAcademicSettings'])
        ->name('admin.settings.index');
    Route::post('/admin/settings', [FeatureMenuController::class, 'updateAcademicSettings'])
        ->name('admin.settings.update');
});

// Dashboard Pengelola
Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/pengelola/dashboard', function () {
        return view('pengelola.dashboard');
    })->name('pengelola.dashboard');

    Route::get('/pengelola/classes', [FeatureMenuController::class, 'pengelolaClasses'])
        ->name('pengelola.classes.index');

    // Manajemen Pertemuan Praktikum (Anggota 5)
    Route::resource('pengelola/meetings', MeetingController::class)
        ->names('pengelola.meetings');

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

    Route::get('/mahasiswa/classes', [FeatureMenuController::class, 'mahasiswaClasses'])
        ->name('mahasiswa.classes.index');

    // Riwayat Absensi Mahasiswa
    Route::get('/mahasiswa/attendances', [AttendanceController::class, 'index'])
        ->name('mahasiswa.attendances.index');
});

require __DIR__.'/grades.php';