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

    public function test_user_dashboard_can_be_rendered_without_bookings_table(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Portal Customer');
        $response->assertSee('Total Booking');
        $response->assertSee('Jadwal Main Terdekat');
        $response->assertSee('Belum ada riwayat booking');
    }

    public function test_user_dashboard_displays_authenticated_user_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Halo, Andi Pratama');
        $response->assertSee('andi@example.com');
    }
}
