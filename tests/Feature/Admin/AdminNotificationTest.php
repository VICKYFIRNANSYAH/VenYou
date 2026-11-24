<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use App\Services\Admin\AdminNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Venue $venue;

    private Court $court;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->venue = Venue::create([
            'name' => 'Arena Sudirman',
            'slug' => 'arena-sudirman',
            'sport' => 'badminton',
            'city' => 'Surabaya',
            'area' => 'Gubeng',
            'address' => 'Jl. Kertajaya Indah No. 10',
            'description' => 'Venue olahraga badminton terlengkap di Surabaya.',
            'image' => 'images/venue-badminton.jpg',
            'facilities' => ['Toilet Bersih', 'Parkir Mobil & Motor'],
            'rules' => ['Wajib sepatu olahraga'],
            'open_hour' => 7,
            'close_hour' => 23,
            'is_active' => true,
        ]);
        $this->court = Court::create([
            'venue_id' => $this->venue->id,
            'name' => 'Lapangan 1 PBSI',
            'surface' => 'Karpet Vinyl PBSI / BWF',
            'size' => '13.4 x 6.1 Meter',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
    }

    public function test_admin_receives_notification_for_pending_booking(): void
    {
        Booking::create([
            'code' => 'VY-NOTIF-01',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '08123456789',
            'customer_email' => 'budi@test.com',
            'court_id' => $this->court->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'total_amount' => 100000,
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);

        $service = app(AdminNotificationService::class);
        $data = $service->getNotifications();

        $this->assertSame(1, $data['unread_count']);
        $this->assertNotEmpty($data['items']);
        $this->assertSame('Menunggu Pembayaran', $data['items']->first()['title']);
        $this->assertStringContainsString('Budi Santoso', $data['items']->first()['subtitle']);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertOk();
        $response->assertSee('Menunggu Pembayaran');
        $response->assertSee('Budi Santoso');
    }

    public function test_admin_receives_notification_for_contact_message(): void
    {
        $this->post(route('contact.send'), [
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
            'topic' => 'booking',
            'message' => 'Halo tim VenYou, bagaimana cara reschedule jadwal main?',
        ])->assertRedirect();

        $service = app(AdminNotificationService::class);
        $data = $service->getNotifications();

        $this->assertTrue($data['items']->contains(fn ($it) => str_contains($it['title'], 'Mengirim pesan bantuan') || str_contains($it['detail'], 'Siti Rahma')));

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertOk();
        $response->assertSee('Siti Rahma');
    }
}
