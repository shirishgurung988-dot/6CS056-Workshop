<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop4FeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_default_user_and_hashes_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/courses');
        $user = User::where('email', 'regular@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('Password123', $user->password);
        $this->assertTrue(password_verify('Password123', $user->password));
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create();

        $this->get('/courses')->assertRedirect('/login');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/courses');
        $this->get('/courses')->assertOk();

        $this->post('/logout')->assertRedirect('/');
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_owner_isolation_and_admin_access(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $ownerCourse = Course::factory()->create(['user_id' => $owner->id]);
        $otherCourse = Course::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner);
        $this->get(route('courses.show', $ownerCourse))->assertOk();
        $this->get(route('courses.show', $otherCourse))->assertForbidden();

        $this->actingAs($admin);
        $this->get(route('courses.show', $otherCourse))->assertOk();
        $this->put(route('courses.update', $otherCourse), [
            'name' => 'Updated by Admin',
            'description' => 'Updated',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])->assertRedirect(route('courses.show', $otherCourse));
    }

    public function test_course_owner_is_set_from_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Owned Course',
            'description' => 'Description',
            'duration' => 6,
            'fee' => 250,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $user->id,
        ]);
    }

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
