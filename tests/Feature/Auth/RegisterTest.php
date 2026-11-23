<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_register_dapat_diakses(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
        $response->assertSee('VENUE FOR YOU');
    }

    public function test_user_baru_dapat_mendaftar(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aldio Khasy',
            'email' => 'aldio@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'aldio@example.com',
            'phone' => '081234567890',
            'role' => 'customer',
        ]);
        $response->assertRedirect('/');
    }

    public function test_tidak_dapat_mendaftar_dengan_email_duplikat(): void
    {
        User::factory()->create([
            'email' => 'duplikat@example.com',
        ]);

        $response = $this->from('/register')->post('/register', [
            'name' => 'User Kedua',
            'email' => 'duplikat@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
    }

    public function test_validasi_konfirmasi_password_tidak_cocok(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'User Salah',
            'email' => 'salah@example.com',
            'password' => 'password123',
            'password_confirmation' => 'berbeda456',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('password');
    }
}
