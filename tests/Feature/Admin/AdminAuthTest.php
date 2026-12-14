<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_admin_dashboard_redirects_to_bookings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertRedirect('/admin/reservasi');
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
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
        Storage::fake('public');

        $admin = User::factory()->create([
            'name' => 'Admin Awal',
            'email' => 'admin@awal.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($admin)->post(route('admin.settings.profile.update'), [
            'name' => 'Admin Baru',
            'email' => 'admin@baru.com',
            'phone' => '081234567899',
            'avatar' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin@baru.com', $admin->email);
        $this->assertSame('081234567899', $admin->phone);
        $this->assertNotNull($admin->avatar);
        Storage::disk('public')->assertExists($admin->avatar);

        // Test hapus avatar
        $removeResponse = $this->actingAs($admin)->post(route('admin.settings.profile.update'), [
            'name' => 'Admin Baru',
            'email' => 'admin@baru.com',
            'phone' => '081234567899',
            'remove_avatar' => '1',
        ]);
        $removeResponse->assertRedirect();
        $admin->refresh();
        $this->assertNull($admin->avatar);
    }

    public function test_customer_list_only_shows_customers_and_excludes_admin(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@utama.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $otherAdmin = User::factory()->create([
            'name' => 'Admin Lain',
            'email' => 'adminlain@utama.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::factory()->create([
            'name' => 'Budi Customer',
            'email' => 'budi@customer.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customers.index'));

        $response->assertOk();
        $response->assertSee('Budi Customer');
        $response->assertDontSee('Admin Lain');
    }

    public function test_admin_settings_users_shows_all_users_and_allows_changing_role(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Pengelola',
            'email' => 'pengelola@venyou.test',
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::factory()->create([
            'name' => 'Siti Customer',
            'email' => 'siti@customer.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.settings.users'));
        $response->assertOk();
        $response->assertSee('Admin Pengelola');
        $response->assertSee('Siti Customer');

        $updateResponse = $this->actingAs($admin)->patch(route('admin.settings.users.role', $customer), [
            'role' => User::ROLE_ADMIN,
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');
        $customer->refresh();
        $this->assertSame(User::ROLE_ADMIN, $customer->role);
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Sendiri',
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.settings.users.role', $admin), [
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $admin->refresh();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
    }

    public function test_admin_can_update_user_status_and_delete_user(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $targetUser = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.settings.users.status', $targetUser), [
            'status' => User::STATUS_INACTIVE,
        ]);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame(User::STATUS_INACTIVE, $targetUser->fresh()->status);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.settings.users.destroy', $targetUser));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $targetUser->id]);
    }

    public function test_admin_can_create_update_and_delete_custom_role(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $createResponse = $this->actingAs($admin)->post(route('admin.settings.roles.store'), [
            'name' => 'Supervisor Lapangan',
            'description' => 'Mengawasi jadwal operasional',
            'permissions' => ['venue-list', 'booking-list', 'booking-checkin'],
        ]);
        $createResponse->assertRedirect();
        $createResponse->assertSessionHas('success');

        $role = Role::where('slug', 'supervisor-lapangan')->first();
        $this->assertNotNull($role);
        $this->assertSame(['venue-list', 'booking-list', 'booking-checkin'], $role->permissions);

        $updateResponse = $this->actingAs($admin)->put(route('admin.settings.roles.update', $role), [
            'name' => 'Supervisor Lapangan Senior',
            'permissions' => ['venue-list', 'booking-list'],
        ]);
        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');
        $this->assertSame('Supervisor Lapangan Senior', $role->fresh()->name);

        $duplicateResponse = $this->actingAs($admin)->post(route('admin.settings.roles.duplicate'), [
            'source_role_id' => $role->id,
            'name' => 'Supervisor Lapangan Duplikat',
        ]);
        $duplicateResponse->assertRedirect();
        $duplicateResponse->assertSessionHas('success');
        $this->assertDatabaseHas('roles', ['name' => 'Supervisor Lapangan Duplikat']);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.settings.roles.destroy', $role));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }
}
