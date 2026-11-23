<?php

namespace Tests\Feature\Admin;

use App\Models\User;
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
            'accounting' => ['admin.accounting.index', 'Accounting'],
            'pembayaran' => ['admin.payments.index', 'Verifikasi Pembayaran'],
            'laporan' => ['admin.reports.index', 'Laporan Transaksi'],
            'activity log' => ['admin.activity-logs.index', 'Activity Log'],
            'profil' => ['admin.settings.profile', 'Informasi Profil'],
            'pengguna' => ['admin.settings.users', 'Pengaturan'],
            'peran' => ['admin.settings.roles', 'Rancangan hak akses'],
        ];
    }

    public function test_sidebar_marks_current_page_as_active(): void
    {
        $this->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false);
    }
}
