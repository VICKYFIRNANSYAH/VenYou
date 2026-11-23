<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_and_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_and_receives_403(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
    }

    public function test_admin_venues_shows_real_database_venues_with_catalog_link(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Venue::create([
            'name' => 'GOR Bulutangkis Mantap',
            'slug' => 'gor-bulutangkis-mantap',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Rungkut',
            'address' => 'Jl. Rungkut Asri No. 10',
            'description' => 'GOR bulutangkis bersih dan luas di Rungkut.',
            'image' => 'images/venue-badminton.jpg',
            'facilities' => ['Toilet', 'Parkir'],
            'open_hour' => 8,
            'close_hour' => 22,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.venues.index'));

        $response->assertOk();
        $response->assertSee('GOR Bulutangkis Mantap');
        $response->assertSee(route('venues.show', 'gor-bulutangkis-mantap'));
    }

    public function test_admin_can_update_profile(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Awal',
            'email' => 'admin@awal.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.settings.profile.update'), [
            'name' => 'Admin Baru',
            'email' => 'admin@baru.com',
            'phone' => '081234567899',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin@baru.com', $admin->email);
        $this->assertSame('081234567899', $admin->phone);
    }
}
