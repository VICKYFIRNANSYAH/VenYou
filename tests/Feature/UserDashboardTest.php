<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_dashboard_redirects_authenticated_user_to_unified_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('profile.edit'));
    }

    public function test_user_profile_displays_authenticated_user_info_and_tabs(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('Andi Pratama');
        $response->assertSee('andi@example.com');
        $response->assertSee('Profil &amp; Keamanan', false);
        $response->assertSee('Riwayat Booking');
    }

    public function test_user_profile_renders_booking_history_tab(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('profile.edit', ['tab' => 'pesanan']));

        $response->assertStatus(200);
        $response->assertSee('Total Booking');
        $response->assertSee('Jadwal Mendatang');
        $response->assertSee('Belum ada riwayat booking');
    }
}
