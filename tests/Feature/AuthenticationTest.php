<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_screen(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_the_login_screen_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('دفتر');
    }

    public function test_a_user_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => Hash::make('secret-pass')]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret-pass',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_is_open_only_while_no_user_exists(): void
    {
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'أول مستخدم',
            'email' => 'first@daftar.test',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_closes_after_the_first_account(): void
    {
        User::factory()->create();

        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'تاني مستخدم',
            'email' => 'second@daftar.test',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 1);
    }

    public function test_a_user_can_sign_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
