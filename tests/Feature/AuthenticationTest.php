<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_can_be_accessed_by_guests(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $response = $this->get(route('public.prodi'));
        $response->assertStatus(200);

        $response = $this->get(route('public.beasiswa'));
        $response->assertStatus(200);

        $response = $this->get(route('public.persyaratan'));
        $response->assertStatus(200);

        $response = $this->get(route('public.timeline'));
        $response->assertStatus(200);

        $response = $this->get(route('public.berita'));
        $response->assertStatus(200);

        $response = $this->get(route('admission'));
        $response->assertStatus(200);
        $response->assertSee('International Admission');
        $response->assertSee('Requirements');
        $response->assertSee('Schedule');
        $response->assertSee('Registration');
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
    }

    public function test_admin_user_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@univ.ac.id',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_mahasiswa_user_is_redirected_to_mahasiswa_dashboard_after_login(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create([
            'email' => 'student@univ.ac.id',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $mahasiswa->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($mahasiswa);
        $response->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_new_students_can_register(): void
    {
        $response = $this->post(route('register.attempt'), [
            'name' => 'Michael Smith',
            'email' => 'michael@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'terms' => 'on',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'michael@example.com',
            'role' => 'mahasiswa',
        ]);
        $response->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_guests_cannot_access_protected_dashboards(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
    }

    public function test_mahasiswa_cannot_access_admin_dashboard(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $response = $this->actingAs($mahasiswa)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_admin_cannot_access_mahasiswa_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('mahasiswa.dashboard'));

        $response->assertStatus(403);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
