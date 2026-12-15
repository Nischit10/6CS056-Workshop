<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndCourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_normal_user(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'role' => 'user',
        ]);
    }

    public function test_protected_routes_require_authentication(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }

    public function test_course_owner_isolation_and_admin_access(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create([
            'name' => 'Laravel',
            'description' => 'Laravel course',
            'duration' => 8,
            'fee' => 1500,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->actingAs($other)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
    }

    public function test_course_create_sets_the_authenticated_user_as_owner(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Owned Course',
            'description' => 'Description',
            'duration' => 4,
            'fee' => 1000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $user->id,
        ]);
    }

    public function test_course_search_preserves_owner_isolation(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $owner->courses()->create([
            'name' => 'Laravel Basics',
            'description' => 'Description',
            'duration' => 4,
            'fee' => 1000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $other->courses()->create([
            'name' => 'Laravel Advanced',
            'description' => 'Description',
            'duration' => 8,
            'fee' => 1500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics']);

        $this->actingAs($admin)
            ->get(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_data_searches_and_paginates(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => "Student {$index}",
                'email' => "student{$index}@example.com",
                'phone' => "070000{$index}",
            ]);
        }

        $this->actingAs($user)
            ->get(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->get(route('students.data', ['search' => 'Student 12', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'Student 12']);
    }
}
