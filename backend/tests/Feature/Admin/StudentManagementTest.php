<?php

namespace Tests\Feature\Admin;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin PresensiQ',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function registerStudent(string $nim, string $email): void
    {
        $this->post(route('admin.students.store'), [
            'nim' => $nim,
            'full_name' => 'Mahasiswa Test',
            'program_studi' => 'Teknik Informatika',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
    }

    public function test_admin_can_register_student_and_issue_serial_number(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        $this->registerStudent('D121240001', 'mhs1@test.com');

        $this->assertDatabaseHas('student_profiles', [
            'nim' => 'D121240001',
            'status' => 'aktif',
        ]);

        $this->assertDatabaseHas('serial_numbers', [
            'serial_number' => 'PRS-' . now()->year . '-0001',
        ]);
    }

    public function test_serial_numbers_are_generated_sequentially(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        $this->registerStudent('D121240001', 'mhs1@test.com');
        $this->registerStudent('D121240002', 'mhs2@test.com');

        $this->assertDatabaseHas('serial_numbers', [
            'serial_number' => 'PRS-' . now()->year . '-0001',
        ]);

        $this->assertDatabaseHas('serial_numbers', [
            'serial_number' => 'PRS-' . now()->year . '-0002',
        ]);
    }

    public function test_admin_can_deactivate_and_reactivate_student(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        $this->registerStudent('D121240001', 'mhs1@test.com');

        $student = StudentProfile::where('nim', 'D121240001')->firstOrFail();

        $this->patch(route('admin.students.toggle-status', $student));

        $this->assertDatabaseHas('student_profiles', [
            'id' => $student->id,
            'status' => 'nonaktif',
        ]);

        $this->patch(route('admin.students.toggle-status', $student));

        $this->assertDatabaseHas('student_profiles', [
            'id' => $student->id,
            'status' => 'aktif',
        ]);
    }

    public function test_student_without_profile_cannot_login(): void
    {
        User::create([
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
    }}
