<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicPeriod;
use App\Models\ClassMembership;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function pengelola(string $email, string $type): PengelolaProfile
    {
        $user = User::create([
            'name' => 'Pengelola ' . $email,
            'email' => $email,
            'password' => 'password123',
            'role' => 'pengelola',
        ]);

        return PengelolaProfile::create([
            'user_id' => $user->id,
            'staff_type' => $type,
        ]);
    }

    private function student(string $nim): StudentProfile
    {
        return StudentProfile::create([
            'nim' => $nim,
            'full_name' => 'Mahasiswa ' . $nim,
            'program_studi' => 'Teknik Informatika',
            'status' => 'aktif',
        ]);
    }

    private function practicum(): Practicum
    {
        return Practicum::firstOrCreate(['code' => 'PRK-01'], ['name' => 'Pemrograman Web']);
    }

    private function period(): AcademicPeriod
    {
        return AcademicPeriod::firstOrCreate(['semester' => 'ganjil', 'academic_year' => '2026/2027']);
    }

    private function makeClass(string $code): PracticumClass
    {
        $lecturer = PengelolaProfile::where('staff_type', 'dosen')->first()
            ?? $this->pengelola('dosen@test.com', 'dosen');

        return PracticumClass::create([
            'practicum_id' => $this->practicum()->id,
            'academic_period_id' => $this->period()->id,
            'lecturer_id' => $lecturer->id,
            'class_code' => $code,
        ]);
    }

    public function test_non_admin_cannot_open_class_page(): void
    {
        $user = User::create([
            'name' => 'Mahasiswa',
            'email' => 'mhs@test.com',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        $response = $this->actingAs($user)->get(route('admin.classes.index'));

        $this->assertNotEquals(200, $response->status());
    }

    public function test_admin_can_create_class_with_assistants(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $assistant = $this->pengelola('asisten@test.com', 'asisten_lab');

        $this->actingAs($this->admin())
            ->post(route('admin.classes.store'), [
                'practicum_id' => $this->practicum()->id,
                'academic_period_id' => $this->period()->id,
                'lecturer_id' => $lecturer->id,
                'class_code' => 'A',
                'assistants' => [$assistant->id],
            ])
            ->assertSessionHasNoErrors();

        $class = PracticumClass::where('class_code', 'A')->firstOrFail();
        $this->assertTrue($class->assistants->contains($assistant->id));
    }

    public function test_class_code_must_be_unique_per_practicum_and_period(): void
    {
        $class = $this->makeClass('A');

        $this->actingAs($this->admin())
            ->post(route('admin.classes.store'), [
                'practicum_id' => $class->practicum_id,
                'academic_period_id' => $class->academic_period_id,
                'lecturer_id' => $class->lecturer_id,
                'class_code' => 'A',
            ])
            ->assertSessionHasErrors('class_code');
    }

    public function test_lecturer_must_have_dosen_staff_type(): void
    {
        $assistant = $this->pengelola('asisten@test.com', 'asisten_lab');

        $this->actingAs($this->admin())
            ->post(route('admin.classes.store'), [
                'practicum_id' => $this->practicum()->id,
                'academic_period_id' => $this->period()->id,
                'lecturer_id' => $assistant->id,
                'class_code' => 'A',
            ])
            ->assertSessionHasErrors('lecturer_id');
    }

    public function test_admin_can_assign_student_to_class(): void
    {
        $admin = $this->admin();
        $class = $this->makeClass('A');
        $student = $this->student('D121240001');

        $this->actingAs($admin)
            ->post(route('admin.classes.members.store', $class), ['student_id' => $student->id])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('class_memberships', [
            'class_id' => $class->id,
            'student_id' => $student->id,
            'status' => 'aktif',
            'assigned_by' => $admin->id,
        ]);
    }

    public function test_student_cannot_be_active_in_two_classes_of_same_practicum_and_period(): void
    {
        $admin = $this->admin();
        $classA = $this->makeClass('A');
        $classB = $this->makeClass('B');
        $student = $this->student('D121240001');

        $this->actingAs($admin)->post(route('admin.classes.members.store', $classA), ['student_id' => $student->id]);
        $this->actingAs($admin)
            ->post(route('admin.classes.members.store', $classB), ['student_id' => $student->id])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('class_memberships', [
            'class_id' => $classB->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_inactive_student_cannot_be_assigned(): void
    {
        $class = $this->makeClass('A');
        $student = $this->student('D121240001');
        $student->update(['status' => 'nonaktif']);

        $this->actingAs($this->admin())
            ->post(route('admin.classes.members.store', $class), ['student_id' => $student->id])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('class_memberships', 0);
    }

    public function test_transfer_keeps_class_history(): void
    {
        $admin = $this->admin();
        $classA = $this->makeClass('A');
        $classB = $this->makeClass('B');
        $student = $this->student('D121240001');

        $this->actingAs($admin)->post(route('admin.classes.members.store', $classA), ['student_id' => $student->id]);
        $oldMembership = ClassMembership::where('class_id', $classA->id)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.classes.members.transfer', [$classA, $oldMembership]), [
                'target_class_id' => $classB->id,
            ])
            ->assertSessionHas('success');

        // Baris lama tetap ada (id sama, supaya presensi dan nilai tidak hilang).
        $this->assertDatabaseHas('class_memberships', ['id' => $oldMembership->id, 'status' => 'dipindahkan']);
        $this->assertDatabaseHas('class_memberships', [
            'class_id' => $classB->id,
            'student_id' => $student->id,
            'status' => 'aktif',
        ]);
        $this->assertDatabaseCount('class_memberships', 2);
    }

    public function test_transfer_back_reactivates_old_membership(): void
    {
        $admin = $this->admin();
        $classA = $this->makeClass('A');
        $classB = $this->makeClass('B');
        $student = $this->student('D121240001');

        $this->actingAs($admin)->post(route('admin.classes.members.store', $classA), ['student_id' => $student->id]);
        $inA = ClassMembership::where('class_id', $classA->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.classes.members.transfer', [$classA, $inA]), ['target_class_id' => $classB->id]);
        $inB = ClassMembership::where('class_id', $classB->id)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.classes.members.transfer', [$classB, $inB]), ['target_class_id' => $classA->id])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('class_memberships', ['id' => $inA->id, 'status' => 'aktif']);
        $this->assertDatabaseHas('class_memberships', ['id' => $inB->id, 'status' => 'dipindahkan']);
        $this->assertDatabaseCount('class_memberships', 2);
    }

    public function test_cannot_transfer_to_class_of_different_period(): void
    {
        $admin = $this->admin();
        $classA = $this->makeClass('A');
        $otherPeriod = AcademicPeriod::create(['semester' => 'genap', 'academic_year' => '2026/2027']);
        $classOther = PracticumClass::create([
            'practicum_id' => $classA->practicum_id,
            'academic_period_id' => $otherPeriod->id,
            'lecturer_id' => $classA->lecturer_id,
            'class_code' => 'A',
        ]);
        $student = $this->student('D121240001');

        $this->actingAs($admin)->post(route('admin.classes.members.store', $classA), ['student_id' => $student->id]);
        $membership = ClassMembership::where('class_id', $classA->id)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.classes.members.transfer', [$classA, $membership]), ['target_class_id' => $classOther->id])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('class_memberships', ['id' => $membership->id, 'status' => 'aktif']);
    }
}
