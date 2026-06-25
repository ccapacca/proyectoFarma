<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_accessible(): void
    {
        $response = $this->get('/registrarse');
        $response->assertStatus(200);
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/registrarse', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'phone'                 => '987654321',
            'password'              => 'Password1',
            'password_confirmation' => 'Password1',
            'terms'                 => '1',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
        $response->assertRedirect(route('login'));
    }

    public function test_registration_requires_valid_password(): void
    {
        $response = $this->post('/registrarse', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'phone'                 => '987654321',
            'password'              => 'weak',
            'password_confirmation' => 'weak',
            'terms'                 => '1',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/iniciar-sesion');
        $response->assertStatus(200);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('Password1'),
            'status'   => 'activo',
            'role'     => 'cliente',
            'phone'    => '987654321',
        ]);

        $response = $this->post('/iniciar-sesion', [
            'email'    => $user->email,
            'password' => 'Password1',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['phone' => '987654321']);

        $response = $this->post('/iniciar-sesion', [
            'email'    => $user->email,
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create(['status' => 'activo', 'phone' => '987654321']);
        $this->actingAs($user);

        $response = $this->post('/cerrar-sesion');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('Password1'),
            'status'   => 'suspendido',
            'phone'    => '987654321',
        ]);

        $response = $this->post('/iniciar-sesion', [
            'email'    => $user->email,
            'password' => 'Password1',
        ]);

        $this->assertGuest();
    }

    public function test_duplicate_email_registration_fails(): void
    {
        User::factory()->create(['email' => 'test@example.com', 'phone' => '987654321']);

        $response = $this->post('/registrarse', [
            'name'                  => 'Other User',
            'email'                 => 'test@example.com',
            'phone'                 => '987654322',
            'password'              => 'Password1',
            'password_confirmation' => 'Password1',
            'terms'                 => '1',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
