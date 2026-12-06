<?php

namespace Tests\Feature\Grading;

use App\Models\AcademicPeriod;
use App\Models\ClassMembership;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\PengelolaProfile;
use App\Models\Practicum;
use App\Models\PracticumClass;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::firstOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin', 'password' => 'password123', 'role' => 'admin']
        );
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

    private function makeClass(PengelolaProfile $lecturer, string $code = 'A'): PracticumClass
    {
        $practicum = Practicum::firstOrCreate(['code' => 'PRK-01'], ['name' => 'Pemrograman Web']);
        $period = AcademicPeriod::firstOrCreate(['semester' => 'ganjil', 'academic_year' => '2026/2027']);

        return PracticumClass::create([
            'practicum_id' => $practicum->id,
            'academic_period_id' => $period->id,
            'lecturer_id' => $lecturer->id,
            'class_code' => $code,
        ]);
    }

    private function enroll(PracticumClass $class, string $nim): ClassMembership
    {
        $user = User::create([
            'name' => 'Mahasiswa ' . $nim,
            'email' => strtolower($nim) . '@test.com',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        $student = StudentProfile::create([
            'user_id' => $user->id,
            'nim' => $nim,
            'full_name' => 'Mahasiswa ' . $nim,
            'program_studi' => 'Teknik Informatika',
            'status' => 'aktif',
        ]);

        return ClassMembership::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'assigned_by' => $this->admin()->id,
            'status' => 'aktif',
        ]);
    }

    /** @return array{0: GradeComponent, 1: GradeComponent} */
    private function components(PracticumClass $class): array
    {
        return [
            GradeComponent::create(['class_id' => $class->id, 'name' => 'UTS', 'weight' => 40]),
            GradeComponent::create(['class_id' => $class->id, 'name' => 'Praktik', 'weight' => 60]),
        ];
    }

    private function saveScores(User $actor, PracticumClass $class, array $scores)
    {
        return $this->actingAs($actor)->put(
            route('pengelola.grades.scores.update', $class),
            ['scores' => $scores]
        );
    }

    public function test_mahasiswa_cannot_open_pengelola_grade_pages(): void
    {
        $class = $this->makeClass($this->pengelola('dosen@test.com', 'dosen'));
        $membership = $this->enroll($class, 'D121240001');

        $this->actingAs($membership->student->user)
            ->get(route('pengelola.grades.index'))
            ->assertForbidden();
    }

    public function test_unassigned_pengelola_cannot_open_class(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $other = $this->pengelola('lain@test.com', 'dosen');
        $class = $this->makeClass($lecturer);

        $this->actingAs($other->user)
            ->get(route('pengelola.grades.show', $class))
            ->assertForbidden();
    }

    public function test_lecturer_and_assigned_assistant_can_open_class(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $assistant = $this->pengelola('asisten@test.com', 'asisten_lab');
        $class = $this->makeClass($lecturer);
        $class->assistants()->attach($assistant->id);

        $this->actingAs($lecturer->user)
            ->get(route('pengelola.grades.show', $class))
            ->assertOk();

        $this->actingAs($assistant->user)
            ->get(route('pengelola.grades.show', $class))
            ->assertOk();

        $this->actingAs($assistant->user)
            ->get(route('pengelola.grades.index'))
            ->assertOk()
            ->assertSee($class->class_code);
    }

    public function test_component_total_weight_cannot_exceed_100(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);

        $this->actingAs($lecturer->user)
            ->post(route('pengelola.grades.components.store', $class), ['name' => 'UTS', 'weight' => 40])
            ->assertRedirect(route('pengelola.grades.show', $class));

        $this->assertDatabaseHas('grade_components', ['class_id' => $class->id, 'name' => 'UTS']);

        $this->actingAs($lecturer->user)
            ->post(route('pengelola.grades.components.store', $class), ['name' => 'Praktik', 'weight' => 70])
            ->assertSessionHasErrors('weight');

        $this->assertDatabaseMissing('grade_components', ['class_id' => $class->id, 'name' => 'Praktik']);
    }

    public function test_component_name_must_be_unique_per_class(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        $this->components($class);

        $this->actingAs($lecturer->user)
            ->post(route('pengelola.grades.components.store', $class), ['name' => 'UTS', 'weight' => 0.01])
            ->assertSessionHasErrors('name');
    }

    public function test_scores_produce_final_grade_and_result(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts, $praktik] = $this->components($class);

        $pass = $this->enroll($class, 'D121240001');
        $fail = $this->enroll($class, 'D121240002');

        $this->saveScores($lecturer->user, $class, [
            $pass->id => [$uts->id => 80, $praktik->id => 70],
            $fail->id => [$uts->id => 50, $praktik->id => 50],
        ])->assertRedirect(route('pengelola.grades.show', $class));

        $passGrade = Grade::where('membership_id', $pass->id)->first();
        $this->assertNotNull($passGrade);
        $this->assertEquals(74.00, (float) $passGrade->score);
        $this->assertSame('lulus', $passGrade->result);
        $this->assertSame($lecturer->user_id, (int) $passGrade->graded_by);

        $failGrade = Grade::where('membership_id', $fail->id)->first();
        $this->assertNotNull($failGrade);
        $this->assertEquals(50.00, (float) $failGrade->score);
        $this->assertSame('tidak_lulus', $failGrade->result);
    }

    public function test_incomplete_scores_do_not_produce_final_grade(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts] = $this->components($class);
        $membership = $this->enroll($class, 'D121240001');

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 90],
        ])->assertRedirect();

        $this->assertDatabaseMissing('grades', ['membership_id' => $membership->id]);
    }

    public function test_clearing_a_score_removes_final_grade(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts, $praktik] = $this->components($class);
        $membership = $this->enroll($class, 'D121240001');

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 80, $praktik->id => 70],
        ]);
        $this->assertDatabaseHas('grades', ['membership_id' => $membership->id]);

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 80, $praktik->id => null],
        ]);
        $this->assertDatabaseMissing('grades', ['membership_id' => $membership->id]);
    }

    public function test_changing_weights_recalculates_final_grades(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts, $praktik] = $this->components($class);
        $membership = $this->enroll($class, 'D121240001');

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 80, $praktik->id => 70],
        ]);

        // Total bobot jadi 90 -> nilai akhir tidak valid, harus dicabut.
        $this->actingAs($lecturer->user)
            ->put(route('pengelola.grades.components.update', [$class, $praktik]), ['name' => 'Praktik', 'weight' => 50])
            ->assertRedirect();
        $this->assertDatabaseMissing('grades', ['membership_id' => $membership->id]);

        // Total bobot kembali 100 (50/50) -> nilai akhir 75.
        $this->actingAs($lecturer->user)
            ->put(route('pengelola.grades.components.update', [$class, $uts]), ['name' => 'UTS', 'weight' => 50])
            ->assertRedirect();

        $grade = Grade::where('membership_id', $membership->id)->first();
        $this->assertNotNull($grade);
        $this->assertEquals(75.00, (float) $grade->score);
    }

    public function test_component_with_scores_cannot_be_deleted(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts, $praktik] = $this->components($class);
        $membership = $this->enroll($class, 'D121240001');

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 80],
        ]);

        $this->actingAs($lecturer->user)
            ->delete(route('pengelola.grades.components.destroy', [$class, $uts]))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('grade_components', ['id' => $uts->id]);

        $this->actingAs($lecturer->user)
            ->delete(route('pengelola.grades.components.destroy', [$class, $praktik]))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('grade_components', ['id' => $praktik->id]);
    }

    public function test_score_must_be_between_0_and_100(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts] = $this->components($class);
        $membership = $this->enroll($class, 'D121240001');

        $this->saveScores($lecturer->user, $class, [
            $membership->id => [$uts->id => 101],
        ])->assertSessionHasErrors('scores.' . $membership->id . '.' . $uts->id);

        $this->assertDatabaseCount('grade_component_scores', 0);
    }

    public function test_cannot_score_membership_from_another_class(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $classA = $this->makeClass($lecturer, 'A');
        $classB = $this->makeClass($lecturer, 'B');
        [$uts] = $this->components($classA);
        $foreign = $this->enroll($classB, 'D121240009');

        $this->saveScores($lecturer->user, $classA, [
            $foreign->id => [$uts->id => 90],
        ])->assertSessionHasErrors('scores');

        $this->assertDatabaseCount('grade_component_scores', 0);
    }

    public function test_mahasiswa_sees_only_own_grades(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');
        $class = $this->makeClass($lecturer);
        [$uts, $praktik] = $this->components($class);

        $mine = $this->enroll($class, 'D121240001');
        $other = $this->enroll($class, 'D121240002');

        $this->saveScores($lecturer->user, $class, [
            $mine->id => [$uts->id => 80, $praktik->id => 70],
            $other->id => [$uts->id => 91, $praktik->id => 91],
        ]);

        $this->actingAs($mine->student->user)
            ->get(route('mahasiswa.grades.index'))
            ->assertOk()
            ->assertSee('74,00')
            ->assertSee('Lulus')
            ->assertDontSee('91,00');
    }

    public function test_pengelola_cannot_open_mahasiswa_grade_page(): void
    {
        $lecturer = $this->pengelola('dosen@test.com', 'dosen');

        $this->actingAs($lecturer->user)
            ->get(route('mahasiswa.grades.index'))
            ->assertForbidden();
    }
}
