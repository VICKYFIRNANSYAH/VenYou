<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Role;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSystemEnhancementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Venue $venue;

    protected Court $court;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->venue = Venue::create([
            'name' => 'Arena Sudirman',
            'slug' => 'arena-sudirman',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Gubeng',
            'address' => 'Jl. Kertajaya Indah No. 10',
            'description' => 'Venue olahraga badminton terlengkap.',
            'image' => 'images/venue-badminton.jpg',
            'facilities' => ['Toilet Bersih', 'Parkir Mobil & Motor'],
            'rules' => ['Wajib sepatu olahraga'],
            'open_hour' => 7,
            'close_hour' => 23,
            'is_active' => true,
        ]);

        $this->court = Court::create([
            'venue_id' => $this->venue->id,
            'name' => 'Lapangan 1',
            'surface' => 'Vinyl',
            'size' => '13.4m x 6.1m',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
    }

    public function test_bookings_venues_and_customers_support_pagination(): void
    {
        // Buat data melebihi 1 halaman (15 per page)
        for ($i = 1; $i <= 18; $i++) {
            Booking::create([
                'code' => sprintf('VY-PAG-%04d', $i),
                'court_id' => $this->court->id,
                'customer_name' => "Customer {$i}",
                'customer_phone' => "0812345678{$i}",
                'customer_email' => "cust{$i}@example.com",
                'booking_date' => now()->addDays($i % 5)->toDateString(),
                'start_time' => '18:00:00',
                'end_time' => '19:00:00',
                'duration_hours' => 1,
                'total_amount' => 100000,
                'status' => Booking::STATUS_CONFIRMED,
            ]);

            User::factory()->create([
                'role' => User::ROLE_CUSTOMER,
                'email' => "user_pag_{$i}@example.com",
            ]);
        }

        // 1. Cek Reservasi paginasi
        $resBooking = $this->actingAs($this->admin)->get(route('admin.bookings.index', ['page' => 2]));
        $resBooking->assertOk()->assertSee('Menampilkan');

        // 2. Cek Customer paginasi
        $resCustomer = $this->actingAs($this->admin)->get(route('admin.customers.index', ['page' => 2]));
        $resCustomer->assertOk()->assertSee('Menampilkan');

        // 3. Cek Pembayaran paginasi
        $resPayment = $this->actingAs($this->admin)->get(route('admin.payments.index', ['page' => 2]));
        $resPayment->assertOk()->assertSee('Menampilkan');
    }

    public function test_custom_role_with_granular_permissions(): void
    {
        // Buat peran kustom Kasir: boleh booking-list, tapi dilarang user-list
        $kasirRole = Role::create([
            'name' => 'Kasir Resepsionis',
            'slug' => 'kasir',
            'description' => 'Petugas kasir dan check-in lapangan.',
            'permissions' => ['booking-list', 'booking-checkin', 'accounting-list'],
            'is_system' => false,
        ]);

        $kasirUser = User::factory()->create([
            'role' => 'kasir',
            'status' => User::STATUS_ACTIVE,
        ]);

        // Kasir dapat mengakses dashboard dan reservasi
        $this->actingAs($kasirUser)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($kasirUser)->get(route('admin.bookings.index'))->assertOk();

        // Kasir terblokir saat mencoba membuka menu manajemen pengguna (hanya super admin)
        $this->actingAs($kasirUser)->get(route('admin.settings.users'))->assertForbidden();
    }

    public function test_expire_pending_bookings_command_releases_slots(): void
    {
        $expiredBooking = Booking::create([
            'code' => 'VY-EXP-001',
            'court_id' => $this->court->id,
            'customer_name' => 'Pemain Telat Bayar',
            'customer_phone' => '081234567890',
            'customer_email' => 'telat@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'total_amount' => 100000,
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->subMinute(),
        ]);

        $validBooking = Booking::create([
            'code' => 'VY-VALID-002',
            'court_id' => $this->court->id,
            'customer_name' => 'Pemain Baru Pesan',
            'customer_phone' => '081234567891',
            'customer_email' => 'baru@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '20:00:00',
            'end_time' => '21:00:00',
            'duration_hours' => 1,
            'total_amount' => 100000,
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(25),
        ]);

        // Jalankan Artisan command
        $this->artisan('bookings:expire-pending')->assertSuccessful();

        $this->assertEquals(Booking::STATUS_CANCELLED, $expiredBooking->fresh()->status);
        $this->assertNotNull($expiredBooking->fresh()->cancelled_at);

        // Pesanan yang belum melewati batas tetap pending
        $this->assertEquals(Booking::STATUS_PENDING, $validBooking->fresh()->status);
    }

    public function test_payment_webhook_confirms_booking_automatically(): void
    {
        $booking = Booking::create([
            'code' => 'VY-HOOK-001',
            'court_id' => $this->court->id,
            'customer_name' => 'Customer Webhook',
            'customer_phone' => '081234567890',
            'customer_email' => 'webhook@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '17:00:00',
            'end_time' => '18:00:00',
            'duration_hours' => 1,
            'total_amount' => 100000,
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);

        $response = $this->postJson(route('api.webhooks.payment'), [
            'order_id' => $booking->code,
            'transaction_status' => 'settlement',
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'booking_status' => Booking::STATUS_CONFIRMED,
            ]);

        $this->assertEquals(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_activity_log_records_events_and_displays_on_admin(): void
    {
        ActivityLog::log(
            action: 'menambahkan venue baru',
            target: 'Arena Sudirman',
            tone: 'success',
            icon: 'building',
            actor: $this->admin
        );

        $response = $this->actingAs($this->admin)->get(route('admin.activity-logs.index'));

        $response->assertOk()
            ->assertSee('menambahkan venue baru')
            ->assertSee('Arena Sudirman');
    }

    public function test_reports_page_and_csv_export(): void
    {
        Booking::create([
            'code' => 'VY-REP-001',
            'court_id' => $this->court->id,
            'customer_name' => 'Customer Laporan',
            'customer_phone' => '081234567890',
            'customer_email' => 'laporan@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '17:00:00',
            'duration_hours' => 2,
            'total_amount' => 200000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        // 1. Tampilan Laporan
        $res = $this->actingAs($this->admin)->get(route('admin.reports.index'));
        $res->assertOk()
            ->assertSee('Laporan Transaksi')
            ->assertSee('Total Omzet Lunas');

        // 2. Unduhan CSV
        $resCsv = $this->actingAs($this->admin)->get(route('admin.reports.export', ['format' => 'csv']));
        $resCsv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $resCsv->headers->get('content-type'));

        // 3. Unduhan XLSX Laporan
        $resXlsx = $this->actingAs($this->admin)->get(route('admin.reports.export.xlsx'));
        $resXlsx->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $resXlsx->headers->get('content-type'));

        // 4. Unduhan XLSX Accounting
        $resAcc = $this->actingAs($this->admin)->get(route('admin.accounting.export'));
        $resAcc->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $resAcc->headers->get('content-type'));

        // 5. Unduhan XLSX Customer
        $resCust = $this->actingAs($this->admin)->get(route('admin.customers.export'));
        $resCust->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $resCust->headers->get('content-type'));

        // 6. Unduhan XLSX Activity Log
        $resLog = $this->actingAs($this->admin)->get(route('admin.activity-logs.export'));
        $resLog->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $resLog->headers->get('content-type'));
    }
}
