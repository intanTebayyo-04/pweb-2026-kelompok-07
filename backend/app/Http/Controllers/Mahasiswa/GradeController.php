<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ClassMembership;
use App\Models\GradeComponent;
use App\Models\GradeComponentScore;

class GradeController extends Controller
{
    public function index()
    {
        $student = auth()->user()?->studentProfile;

        abort_unless($student, 403, 'Profil mahasiswa tidak ditemukan.');

        // Riwayat: semua keanggotaan kelas (termasuk kelas lama yang sudah dipindahkan).
        $memberships = ClassMembership::with(['practicumClass.practicum', 'practicumClass.academicPeriod', 'grade'])
            ->where('student_id', $student->id)
            ->orderByDesc('id')
            ->get();

        $components = GradeComponent::whereIn('class_id', $memberships->pluck('class_id'))
            ->orderBy('id')
            ->get()
            ->groupBy('class_id');

        $scores = GradeComponentScore::whereIn('membership_id', $memberships->pluck('id'))
            ->get()
            ->groupBy('membership_id')
            ->map(fn ($rows) => $rows->keyBy('component_id'));

        return view('mahasiswa.grades.index', compact('student', 'memberships', 'components', 'scores'));
    }
}
