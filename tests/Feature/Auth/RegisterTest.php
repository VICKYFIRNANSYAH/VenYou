<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_register_dapat_diakses(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_user_baru_dapat_mendaftar(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aldio Khasy',
            'email' => 'aldio@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'aldio@example.com',
            'role' => 'customer',
        ]);
    }
}
