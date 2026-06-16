<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_the_required_form_and_identity(): void
    {
        $response = $this->get('/login');

        $response
            ->assertOk()
            ->assertSee('Sistem Informasi')
            ->assertSee('Monitoring Kegiatan Lapangan')
            ->assertSee('BBWS Sumatera II')
            ->assertSee('2026')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('id="togglePassword"', false)
            ->assertSee('name="_token"', false)
            ->assertDontSee('Register')
            ->assertDontSee('Lupa Password')
            ->assertDontSee('Forgot Password');
    }

    public function test_users_are_redirected_to_their_role_dashboard_after_login(): void
    {
        $dashboardPaths = [
            'admin' => '/admin/dashboard',
            'pimpinan' => '/pimpinan/dashboard',
            'petugas' => '/petugas/dashboard',
        ];

        foreach ($dashboardPaths as $role => $dashboardPath) {
            $user = User::factory()->create([
                'email' => "{$role}@example.com",
                'password' => Hash::make('password-rahasia'),
                'role' => $role,
            ]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password-rahasia',
            ]);

            $response->assertRedirect($dashboardPath);
            $this->assertAuthenticatedAs($user);

            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password-benar'),
            'role' => 'admin',
        ]);

        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ]);

        $response
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ]);

        $this->assertGuest();
    }

    public function test_login_page_displays_authentication_error_after_failed_login(): void
    {
        $user = User::factory()->create([
            'email' => 'petugas@example.com',
            'password' => Hash::make('password-benar'),
            'role' => 'petugas',
        ]);

        $response = $this
            ->from('/login')
            ->followingRedirects()
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password-salah',
            ]);

        $response
            ->assertOk()
            ->assertSee('Login gagal')
            ->assertSee('Email atau password yang Anda masukkan salah.')
            ->assertSee('value="'.$user->email.'"', false);
    }

    public function test_authenticated_user_cannot_open_login_page_again(): void
    {
        $user = User::factory()->create([
            'role' => 'pimpinan',
        ]);

        $this
            ->actingAs($user)
            ->get('/login')
            ->assertRedirect('/pimpinan/dashboard');
    }

    public function test_role_middleware_allows_matching_role_and_rejects_other_roles(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])
            ->get('/_test/admin-area', fn () => response('OK'));

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $petugas = User::factory()->create([
            'role' => 'petugas',
        ]);

        $this
            ->actingAs($admin)
            ->get('/_test/admin-area')
            ->assertOk()
            ->assertSee('OK');

        $this
            ->actingAs($petugas)
            ->get('/_test/admin-area')
            ->assertForbidden();
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        Route::middleware(['web', 'auth'])
            ->get('/_test/authenticated-area', fn () => response('OK'));

        $this
            ->get('/_test/authenticated-area')
            ->assertRedirect('/login');
    }
}
