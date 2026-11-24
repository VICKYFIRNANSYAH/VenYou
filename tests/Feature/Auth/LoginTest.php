<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_diakses(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun');
        $response->assertSee('VENUE FOR YOU');
    }

    public function test_user_customer_dapat_login_dan_diarahkan_ke_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'name' => 'Customer Satu',
            'password' => 'password123',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->post('/login', [
            'login' => 'customer@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('profile.edit'));
    }

    public function test_user_dapat_login_menggunakan_username_atau_nama(): void
    {
        $user = User::factory()->create([
            'name' => 'aldiopratama',
            'email' => 'aldio@example.com',
            'password' => 'password123',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->post('/login', [
            'login' => 'aldiopratama',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('profile.edit'));
    }

    public function test_user_admin_dapat_login_dan_diarahkan_ke_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@venyou.id',
            'password' => 'adminsecret123',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@venyou.id',
            'password' => 'adminsecret123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_gagal_login_dengan_password_salah(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'user@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_user_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_login_dengan_remember_me(): void
    {
        $user = User::factory()->create([
            'email' => 'remember@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'remember@example.com',
            'password' => 'password123',
            'remember' => 'on',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertCookie(auth()->guard()->getRecallerName());
    }

    public function test_user_nonaktif_tidak_dapat_login(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'status' => User::STATUS_INACTIVE,
        ]);

        $response = $this->post('/login', [
            'login' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['login']);
    }
}
