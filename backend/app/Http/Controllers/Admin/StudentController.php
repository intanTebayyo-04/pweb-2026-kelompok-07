<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\SerialNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = StudentProfile::with(['user', 'serialNumber'])
            ->latest()
            ->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request, SerialNumberGenerator $generator)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:255', 'unique:student_profiles,nim'],
            'full_name' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated, $generator) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'mahasiswa',
            ]);

            $student = StudentProfile::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'full_name' => $validated['full_name'],
                'program_studi' => $validated['program_studi'],
            ]);

            $generator->generate($student, (int) auth()->id());
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan dan nomor seri diterbitkan.');
    }

    public function edit(StudentProfile $student)
    {
        $student->load('user');

        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, StudentProfile $student)
    {
        $validated = $request->validate([
            'nim' => [
                'required',
                'string',
                'max:255',
                Rule::unique('student_profiles', 'nim')->ignore($student->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->user_id),
            ],
        ]);

        DB::transaction(function () use ($validated, $student) {
            $student->update([
                'nim' => $validated['nim'],
                'full_name' => $validated['full_name'],
                'program_studi' => $validated['program_studi'],
            ]);

            if ($student->user) {
                $student->user->update([
                    'name' => $validated['full_name'],
                    'email' => $validated['email'],
                ]);
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function toggleStatus(StudentProfile $student)
    {
        $newStatus = $student->status === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        DB::transaction(function () use ($student, $newStatus) {
            $student->update([
                'status' => $newStatus,
            ]);
        });

        $message = $newStatus === 'aktif'
            ? 'Akun mahasiswa berhasil diaktifkan kembali.'
            : 'Akun mahasiswa berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.students.index')
            ->with('success', $message);
    }
        public function test_student_without_profile_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Mahasiswa Tanpa Profil',
            'email' => 'tanpaprofil@test.com',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        $this->post(route('login.process'), [
            'email' => 'tanpaprofil@test.com',
            'password' => 'password123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_student_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Mahasiswa Nonaktif',
            'email' => 'nonaktif@test.com',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        StudentProfile::create([
            'user_id' => $user->id,
            'nim' => 'D121240099',
            'full_name' => 'Mahasiswa Nonaktif',
            'program_studi' => 'Teknik Informatika',
            'status' => 'nonaktif',
        ]);

        $this->post(route('login.process'), [
            'email' => 'nonaktif@test.com',
            'password' => 'password123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
