<?php

namespace Tests\Feature;

use App\Models\Course;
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
}
