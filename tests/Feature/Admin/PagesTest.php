<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Memastikan setiap menu sidebar admin dapat dibuka (dengan & tanpa data contoh).
 * Saat menambah menu baru di config/admin_menu.php, tambahkan juga di adminPages().
 */
class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
    }

    #[DataProvider('adminPages')]
    public function test_every_admin_menu_page_renders(string $routeName, string $heading): void
    {
        foreach ([false, true] as $demo) {
            config(['venyou.demo_data' => $demo]);

            $this->get(route($routeName))->assertOk()->assertSee($heading, false);
        }
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function adminPages(): array
    {
        return [
            'reservasi' => ['admin.bookings.index', 'Reservasi'],
            'venue' => ['admin.venues.index', 'Venue &amp; Lapangan'],
            'customer' => ['admin.customers.index', 'Customer'],
            'pesan' => ['admin.messages.index', 'Kotak Pesan'],
            'accounting' => ['admin.accounting.index', 'Accounting'],
            'laporan' => ['admin.reports.index', 'Laporan Transaksi'],
            'activity log' => ['admin.activity-logs.index', 'Activity Log'],
            'profil' => ['admin.settings.profile', 'Informasi Profil'],
            'pengguna' => ['admin.settings.users', 'Pengaturan'],
            'peran' => ['admin.settings.roles', 'Pengaturan'],
        ];
    }

    public function test_sidebar_marks_current_page_as_active(): void
    {
        $this->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false);
    }

    public function test_accounting_page_renders_with_real_bookings(): void
    {
        $venue = Venue::create([
            'name' => 'Arena Sudirman',
            'slug' => 'arena-sudirman',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Gubeng',
            'address' => 'Jl. Kertajaya',
            'description' => 'Deskripsi venue',
            'image' => 'images/venue.jpg',
            'facilities' => ['Toilet'],
            'rules' => ['Tertib'],
            'open_hour' => 7,
            'close_hour' => 23,
            'is_active' => true,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Lapangan 1',
            'surface' => 'Vinyl',
            'size' => 'Standar',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'code' => 'VY-261125-ACTEST',
            'court_id' => $court->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 2,
            'total_amount' => 200000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'order_id' => 'ORDER-ACTEST-1',
            'amount' => 200000,
            'status' => Payment::STATUS_PAID,
            'payment_type' => 'bca_va',
        ]);

        $this->get(route('admin.accounting.index'))
            ->assertOk()
            ->assertSee('Accounting')
            ->assertSee('Pembayaran reservasi Arena Sudirman')
            ->assertSee('VY-261125-ACTEST')
            ->assertSee('BCA Virtual Account');
    }

    public function test_payment_channel_labels_and_transactions_page(): void
    {
        $venue = Venue::create([
            'name' => 'Stadion Merdeka',
            'slug' => 'stadion-merdeka',
            'sport' => 'futsal',
            'city' => 'Surabaya',
            'area' => 'Rungkut',
            'address' => 'Jl. Rungkut',
            'description' => 'Deskripsi venue',
            'image' => 'images/venue.jpg',
            'facilities' => ['Toilet'],
            'rules' => ['Tertib'],
            'open_hour' => 7,
            'close_hour' => 23,
            'is_active' => true,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Lapangan A',
            'surface' => 'Interlock',
            'size' => 'Standar',
            'price_per_hour' => 150000,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'code' => 'VY-261125-PAYTEST',
            'court_id' => $court->id,
            'customer_name' => 'Siti Nurhaliza',
            'customer_phone' => '081234567891',
            'customer_email' => 'siti@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'duration_hours' => 1,
            'total_amount' => 150000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'order_id' => 'ORDER-QRIS-1',
            'amount' => 150000,
            'status' => Payment::STATUS_PAID,
            'payment_type' => 'qris',
        ]);

        $this->assertSame('QRIS', $payment->channelLabel());
        $this->assertSame('QRIS', $booking->fresh()->paymentMethodLabel());

        $this->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Transaksi Pembayaran')
            ->assertSee('VY-261125-PAYTEST')
            ->assertSee('QRIS');
    }
}
