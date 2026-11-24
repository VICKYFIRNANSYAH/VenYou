<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_menu_standar_dan_tombol_masuk_daftar(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Beranda');
        $response->assertSee('Venue');
        $response->assertSee('FAQ');
        $response->assertSee('Kontak');
        $response->assertSee('Masuk');
        $response->assertSee('Daftar');
        $response->assertDontSee('Keluar');
        $response->assertDontSee('Masuk sebagai');
    }

    public function test_customer_login_menampilkan_menu_ringkas_dan_dropdown_profil(): void
    {
        $user = User::factory()->create([
            'name' => 'Muhammad Vicky Firnansyah Long Name Test',
            'email' => 'vicky@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);

        // Menu utama tetap ringkas seperti home
        $response->assertSee('Beranda');
        $response->assertSee('Venue');
        $response->assertSee('FAQ');
        $response->assertSee('Kontak');

        // Bagian auth berganti ke dropdown profil dan nama
        $response->assertSee('Muhammad Vicky Firnansyah Long Name Test');
        $response->assertSee('Profil Saya');
        $response->assertSee('Riwayat Booking');
        $response->assertSee('Dashboard');
        $response->assertSee('Keluar');

        // Tautan admin & tombol tamu tidak muncul
        $response->assertDontSee('Panel Admin');
        $response->assertDontSee('btn-primary rounded-full px-5">Daftar', false);
    }

    public function test_admin_login_menampilkan_opsi_profil_pengelola_dan_panel_admin(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator VenYou',
            'email' => 'admin@venyou.id',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertStatus(200);

        // Menu utama tetap bersih
        $response->assertSee('Beranda');
        $response->assertSee('Venue');
        $response->assertSee('FAQ');
        $response->assertSee('Kontak');

        // Dropdown profil menampilkan opsi admin
        $response->assertSee('Panel Admin');
        $response->assertSee('Keluar');
        $response->assertSee('Admin');
    }
}
