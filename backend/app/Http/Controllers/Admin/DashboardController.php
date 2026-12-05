<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'students' => StudentProfile::count(),
            'pengelola' => PengelolaProfile::count(),
            'practicums' => Practicum::count(),
            'classes' => PracticumClass::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}