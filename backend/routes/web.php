
<?php

use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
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
});

// Dashboard Pengelola
Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/pengelola/dashboard', function () {
        return view('pengelola.dashboard');
    })->name('pengelola.dashboard');

    // Manajemen Pertemuan Praktikum
    Route::resource('pengelola/meetings', MeetingController::class)
        ->names('pengelola.meetings');

    // Halaman Pengelola
    Route::view('/admin/pengelola', 'admin.pengelola.index')
        ->name('pengelola.index');
});

// Dashboard Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('mahasiswa.dashboard');
});
