<?php

use App\Http\Controllers\Mahasiswa\GradeController as MahasiswaGradeController;
use App\Http\Controllers\Pengelola\GradeComponentController;
use App\Http\Controllers\Pengelola\GradeController as PengelolaGradeController;
use Illuminate\Support\Facades\Route;

// Modul Penilaian (Anggota 7). Di-include dari routes/web.php.

Route::middleware(['auth', 'role:pengelola'])
    ->prefix('pengelola/grades')
    ->name('pengelola.grades.')
    ->group(function () {
        Route::get('/', [PengelolaGradeController::class, 'index'])->name('index');

        Route::get('/classes/{practicumClass}', [PengelolaGradeController::class, 'show'])->name('show');
        Route::put('/classes/{practicumClass}/scores', [PengelolaGradeController::class, 'saveScores'])->name('scores.update');

        Route::post('/classes/{practicumClass}/components', [GradeComponentController::class, 'store'])->name('components.store');
        Route::put('/classes/{practicumClass}/components/{gradeComponent}', [GradeComponentController::class, 'update'])->name('components.update');
        Route::delete('/classes/{practicumClass}/components/{gradeComponent}', [GradeComponentController::class, 'destroy'])->name('components.destroy');
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->get('/mahasiswa/grades', [MahasiswaGradeController::class, 'index'])
    ->name('mahasiswa.grades.index');
