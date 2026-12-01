<?php

namespace Tests\Feature;

use App\Exceptions\SlotUnavailableException;
use App\Models\Booking;
use App\Models\Role;
use App\Models\User;
use App\Models\Venue;
use App\Services\BookingService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_blocked_after_five_failed_attempts(): void
    {
        User::factory()->create(['email' => 'korban@example.test', 'password' => 'rahasia-benar']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'korban@example.test', 'password' => 'salah-'.$i])->assertSessionHasErrors('login');
        }

        // Percobaan ke-6 ditolak walau sandinya benar.
        $this->post('/login', ['login' => 'korban@example.test', 'password' => 'rahasia-benar'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_successful_login_resets_the_attempt_counter(): void
    {
        User::factory()->create(['email' => 'ok@example.test', 'password' => 'rahasia-benar']);

        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', ['login' => 'ok@example.test', 'password' => 'salah']);
        }
        $this->post('/login', ['login' => 'ok@example.test', 'password' => 'rahasia-benar'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_login_by_name_is_refused_when_the_name_is_shared(): void
    {
        User::factory()->create(['name' => 'Andi', 'email' => 'andi1@example.test', 'password' => 'sandi-andi-1']);
        User::factory()->create(['name' => 'Andi', 'email' => 'andi2@example.test', 'password' => 'sandi-andi-2']);

        $this->post('/login', ['login' => 'Andi', 'password' => 'sandi-andi-1'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/login')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(self), payment=()');
    }

    private function staff(array $permissions): User
    {
        Role::create(['name' => 'Staf Uji', 'slug' => 'staf-uji', 'permissions' => $permissions, 'is_system' => false]);

        return User::factory()->create(['role' => 'staf-uji', 'status' => 'active']);
    }

    public function test_staff_without_permission_cannot_open_or_export_admin_pages(): void
    {
        $staff = $this->staff(['booking-list']);

        $this->actingAs($staff)->get(route('admin.bookings.index'))->assertOk();

        $this->actingAs($staff)->get(route('admin.customers.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.customers.export'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.accounting.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.reports.export.xlsx'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.venues.index'))->assertForbidden();
    }

    public function test_staff_status_change_requires_the_matching_permission(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::first()->courts->first();
        $booking = app(BookingService::class)->createBooking($court, now()->addDay(), 10, 1, ['name' => 'A', 'phone' => '0812', 'email' => 'a@example.test']);

        $viewer = $this->staff(['booking-list']);
        $this->actingAs($viewer)->patch(route('admin.bookings.status', $booking), ['status' => 'cancelled'])->assertForbidden();
        $this->assertSame('pending', $booking->fresh()->status);

        $canceller = User::factory()->create(['role' => 'staf-uji', 'status' => 'active']);
        $this->staffRoleUpdate(['booking-list', 'booking-cancel']);
        $this->actingAs($canceller)->patch(route('admin.bookings.status', $booking), ['status' => 'cancelled'])->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    private function staffRoleUpdate(array $permissions): void
    {
        Role::where('slug', 'staf-uji')->update(['permissions' => json_encode($permissions)]);
    }

    public function test_full_admin_keeps_access_to_everything(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);

        $this->actingAs($admin)->get(route('admin.customers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.accounting.index'))->assertOk();
    }

    public function test_csv_export_neutralises_spreadsheet_formulas(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::first()->courts->first();
        $booking = app(BookingService::class)->createBooking($court, now()->addDay(), 10, 1, ['name' => '=HYPERLINK("http://jahat.test","klik")', 'phone' => '0812', 'email' => 'a@example.test']);
        $booking->update(['status' => Booking::STATUS_CONFIRMED]);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'active']);
        $csv = $this->actingAs($admin)->get('/admin/accounting/laporan/export-csv?periode=all')->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString(',=HYPERLINK', $csv);
    }

    public function test_registering_with_a_guests_email_does_not_expose_their_bookings(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::first()->courts->first();
        $booking = app(BookingService::class)->createBooking($court, now()->addDay(), 10, 1, ['name' => 'Korban', 'phone' => '081234500000', 'email' => 'korban@example.test']);

        $this->post('/register', [
            'name' => 'Penyerang', 'email' => 'korban@example.test', 'phone' => '081299999999',
            'password' => 'password123', 'password_confirmation' => 'password123', 'terms' => '1',
        ]);

        $this->assertNull($booking->fresh()->user_id);
    }

    public function test_guest_booking_is_linked_after_proving_code_and_phone_while_logged_in(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::first()->courts->first();
        $booking = app(BookingService::class)->createBooking($court, now()->addDay(), 10, 1, ['name' => 'Pemilik', 'phone' => '081234500000', 'email' => 'pemilik@example.test']);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('booking.find'), ['code' => $booking->code, 'phone' => '081234500000'])->assertRedirect();

        $this->assertSame($user->id, $booking->fresh()->user_id);
    }

    public function test_staff_with_only_user_list_cannot_modify_users(): void
    {
        $staff = $this->staff(['user-list']);
        $victim = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($staff)->get(route('admin.settings.users'))->assertOk();

        $this->actingAs($staff)->post(route('admin.settings.users.store'), [
            'name' => 'Admin Baru', 'email' => 'baru@example.test', 'role' => 'admin', 'password' => 'password123', 'status' => 'active',
        ])->assertForbidden();
        $this->actingAs($staff)->put(route('admin.settings.users.update', $victim), [
            'name' => 'X', 'email' => 'x@example.test', 'role' => 'customer', 'status' => 'active', 'password' => 'diganti-123',
        ])->assertForbidden();
        $this->actingAs($staff)->delete(route('admin.settings.users.destroy', $victim))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'baru@example.test']);
        $this->assertDatabaseHas('users', ['id' => $victim->id]);
    }

    public function test_staff_cannot_promote_themselves_or_others_to_admin(): void
    {
        $staff = $this->staff(['user-list', 'user-create', 'user-edit']);
        $other = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        // Mengedit akun sendiri tidak boleh mengubah peran menjadi admin.
        $this->actingAs($staff)->put(route('admin.settings.users.update', $staff), [
            'name' => $staff->name, 'email' => $staff->email, 'role' => 'admin', 'status' => 'active',
        ])->assertForbidden();
        $this->assertSame('staf-uji', $staff->fresh()->role);

        $this->actingAs($staff)->patch(route('admin.settings.users.role', $other), ['role' => 'admin'])->assertForbidden();
        $this->actingAs($staff)->post(route('admin.settings.users.store'), [
            'name' => 'Admin Baru', 'email' => 'baru@example.test', 'role' => 'admin', 'password' => 'password123', 'status' => 'active',
        ])->assertForbidden();

        $this->assertSame('customer', $other->fresh()->role);
    }

    public function test_staff_cannot_touch_administrator_accounts(): void
    {
        $staff = $this->staff(['user-list', 'user-edit', 'user-delete']);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($staff)->put(route('admin.settings.users.update', $admin), [
            'name' => 'Diretas', 'email' => 'diretas@example.test', 'role' => 'admin', 'status' => 'active', 'password' => 'diretas-123',
        ])->assertForbidden();
        $this->actingAs($staff)->patch(route('admin.settings.users.status', $admin), ['status' => 'inactive'])->assertForbidden();
        $this->actingAs($staff)->delete(route('admin.settings.users.destroy', $admin))->assertForbidden();
        $this->actingAs($staff)->post(route('admin.settings.users.bulk'), ['ids' => [$admin->id], 'action' => 'delete'])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'status' => 'active']);
    }

    public function test_staff_cannot_escalate_through_role_management(): void
    {
        $staff = $this->staff(['role-list', 'role-create', 'role-edit', 'role-delete']);
        $role = Role::where('slug', 'staf-uji')->first();

        // Mengubah peran sendiri menjadi semua izin.
        $this->actingAs($staff)->put(route('admin.settings.roles.update', $role), [
            'name' => $role->name, 'permissions' => Role::allPermissionKeys(),
        ])->assertForbidden();

        // Membuat peran dengan izin yang tidak dimiliki.
        $this->actingAs($staff)->post(route('admin.settings.roles.store'), [
            'name' => 'Super', 'permissions' => ['user-edit', 'user-create'],
        ])->assertForbidden();

        // Izin di luar daftar sah ditolak validasi.
        $this->actingAs($staff)->post(route('admin.settings.roles.store'), [
            'name' => 'Aneh', 'permissions' => ['role-list', 'izin-ngawur'],
        ])->assertSessionHasErrors('permissions.1');

        $this->assertSame(['role-list', 'role-create', 'role-edit', 'role-delete'], $role->fresh()->permissions);
    }

    public function test_full_admin_can_still_manage_users_and_roles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.settings.users.store'), [
            'name' => 'Staf Baru', 'email' => 'stafbaru@example.test', 'role' => 'customer', 'password' => 'password123', 'status' => 'active',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'stafbaru@example.test']);

        $this->actingAs($admin)->post(route('admin.settings.roles.store'), [
            'name' => 'Kasir', 'permissions' => ['booking-list', 'payment-verify'],
        ])->assertRedirect();
        $this->assertDatabaseHas('roles', ['slug' => 'kasir']);

        // Admin tetap tidak bisa mengubah peran akunnya sendiri lewat form.
        $this->actingAs($admin)->put(route('admin.settings.users.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'customer', 'status' => 'inactive',
        ])->assertRedirect();
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame('active', $admin->fresh()->status);
    }

    public function test_guest_booking_with_a_victims_email_is_not_attached_to_their_account(): void
    {
        $this->seed(VenueSeeder::class);
        User::factory()->create(['email' => 'korban@example.test']);
        $court = Venue::first()->courts->first();

        $booking = app(BookingService::class)->createBooking($court, now()->addDay(), 10, 1, ['name' => 'Penyusup', 'phone' => '081234500001', 'email' => 'korban@example.test']);

        $this->assertNull($booking->user_id);
    }

    public function test_one_customer_cannot_hoard_slots_with_many_pending_bookings(): void
    {
        $this->seed(VenueSeeder::class);
        $court = Venue::first()->courts->first();
        $service = app(BookingService::class);
        $customer = ['name' => 'Penimbun', 'phone' => '081234500002', 'email' => 'penimbun@example.test'];

        foreach ([8, 10, 12] as $hour) {
            $service->createBooking($court, now()->addDay(), $hour, 1, $customer);
        }

        $this->expectException(SlotUnavailableException::class);
        $service->createBooking($court, now()->addDay(), 14, 1, $customer);
    }

    public function test_admin_profile_requires_current_password_to_change_password(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'password' => 'sandi-lama-123']);
        $data = ['name' => $admin->name, 'email' => $admin->email, 'password' => 'sandi-baru-123', 'password_confirmation' => 'sandi-baru-123'];

        $this->actingAs($admin)->post(route('admin.settings.profile.update'), $data)->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->post(route('admin.settings.profile.update'), $data + ['current_password' => 'sandi-lama-123'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('sandi-baru-123', $admin->fresh()->password));
    }
}
