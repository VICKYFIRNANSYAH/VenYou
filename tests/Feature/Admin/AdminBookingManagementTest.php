<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingManagementTest extends TestCase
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
            'size' => '13.4m x 6.1m (Standar BWF)',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
    }

    protected function createBooking(array $attributes = []): Booking
    {
        return Booking::create(array_merge([
            'code' => 'VY-261124-'.uniqid(),
            'court_id' => $this->court->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => now()->format('H:00:00'),
            'end_time' => now()->addHours(2)->format('H:00:00'),
            'duration_hours' => 2,
            'total_amount' => 200000,
            'status' => Booking::STATUS_CONFIRMED,
        ], $attributes));
    }

    public function test_admin_can_view_bookings_list(): void
    {
        $booking = $this->createBooking();

        $response = $this->actingAs($this->admin)->get(route('admin.bookings.index'));

        $response->assertOk();
        $response->assertSee($booking->code);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Arena Sudirman');
    }

    public function test_admin_can_filter_bookings_by_status(): void
    {
        $confirmed = $this->createBooking([
            'customer_name' => 'Pelanggan Confirmed',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $checked = $this->createBooking([
            'customer_name' => 'Pelanggan Checked',
            'status' => Booking::STATUS_CHECKED,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bookings.index', ['status' => 'confirmed']));

        $response->assertOk();
        $response->assertSee($confirmed->customer_name);
        $response->assertDontSee($checked->customer_name);
    }

    public function test_admin_can_scan_qr_code_and_get_valid_booking_details(): void
    {
        $booking = $this->createBooking([
            'code' => 'VY-261124-ABCDE',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'VY-261124-ABCDE',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'confirmed',
            'can_checkin' => true,
            'booking' => [
                'code' => 'VY-261124-ABCDE',
                'customer_name' => 'Budi Santoso',
                'is_paid' => true,
            ],
        ]);
    }

    public function test_admin_can_scan_full_url_containing_qr_code(): void
    {
        $booking = $this->createBooking([
            'code' => 'VY-261124-XYZ99',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $fullUrl = 'https://venyou.test/booking/VY-261124-XYZ99?signature=12345';

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => $fullUrl,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'booking' => [
                'code' => 'VY-261124-XYZ99',
            ],
        ]);
    }

    public function test_admin_can_auto_checkin_booking_via_qr_scanner(): void
    {
        $booking = $this->createBooking([
            'code' => 'VY-261124-AUTO1',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'VY-261124-AUTO1',
            'auto_checkin' => true,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'checked',
            'can_checkin' => false,
        ]);

        $this->assertSame(Booking::STATUS_CHECKED, $booking->fresh()->status);
    }

    public function test_admin_receives_warning_when_scanning_already_checked_in_ticket(): void
    {
        $booking = $this->createBooking([
            'code' => 'VY-261124-CHECK',
            'status' => Booking::STATUS_CHECKED,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'VY-261124-CHECK',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'already_checked',
            'can_checkin' => false,
        ]);
    }

    public function test_admin_cannot_checkin_cancelled_or_pending_ticket(): void
    {
        $cancelled = $this->createBooking([
            'code' => 'VY-261124-BATAL',
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $resCancelled = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'VY-261124-BATAL',
        ]);
        $resCancelled->assertStatus(400);

        $pending = $this->createBooking([
            'code' => 'VY-261124-BELUM',
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);

        $resPending = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'VY-261124-BELUM',
        ]);
        $resPending->assertStatus(400);
    }

    public function test_admin_can_update_booking_status_manually(): void
    {
        $booking = $this->createBooking([
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        // Check in
        $resCheckin = $this->actingAs($this->admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CHECKED,
        ]);
        $resCheckin->assertRedirect();
        $this->assertSame(Booking::STATUS_CHECKED, $booking->fresh()->status);

        // Selesai
        $resComplete = $this->actingAs($this->admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_COMPLETED,
        ]);
        $resComplete->assertRedirect();
        $this->assertSame(Booking::STATUS_COMPLETED, $booking->fresh()->status);
    }

    public function test_admin_can_bulk_action_on_bookings(): void
    {
        $b1 = $this->createBooking(['status' => Booking::STATUS_CONFIRMED]);
        $b2 = $this->createBooking(['status' => Booking::STATUS_CONFIRMED]);

        $res = $this->actingAs($this->admin)->post(route('admin.bookings.bulk'), [
            'ids' => [$b1->id, $b2->id],
            'action' => 'checkin',
        ]);

        $res->assertRedirect();
        $this->assertSame(Booking::STATUS_CHECKED, $b1->fresh()->status);
        $this->assertSame(Booking::STATUS_CHECKED, $b2->fresh()->status);
    }

    public function test_admin_can_verify_ticket_via_ajax_and_status_changes_to_checked(): void
    {
        $booking = $this->createBooking([
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->patchJson(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CHECKED,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'checked',
            ]);

        $this->assertSame(Booking::STATUS_CHECKED, $booking->fresh()->status);
    }

    public function test_checked_booking_automatically_transitions_to_completed_after_end_time(): void
    {
        $booking = $this->createBooking([
            'booking_date' => now()->subDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => Booking::STATUS_CHECKED,
        ]);

        // displayStatus() automatically reports completed
        $this->assertSame(Booking::STATUS_COMPLETED, $booking->displayStatus());

        // syncCompleted() updates database record
        Booking::syncCompleted();
        $this->assertSame(Booking::STATUS_COMPLETED, $booking->fresh()->status);
    }

    public function test_admin_can_scan_by_guest_customer_name(): void
    {
        $booking = $this->createBooking([
            'customer_name' => 'Ahmad Dahlan',
            'customer_phone' => '081299887766',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'Ahmad Dahlan',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'confirmed',
            'can_checkin' => true,
            'booking' => [
                'id' => $booking->id,
                'customer_name' => 'Ahmad Dahlan',
                'customer_phone' => '081299887766',
            ],
        ]);
    }

    public function test_admin_receives_multiple_matches_when_searching_ambiguous_name(): void
    {
        $bookingToday = $this->createBooking([
            'customer_name' => 'Siti Nurhaliza',
            'booking_date' => now()->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $bookingTomorrow = $this->createBooking([
            'customer_name' => 'Siti Nurhaliza',
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '16:00:00',
            'end_time' => '18:00:00',
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'code' => 'Siti Nurhaliza',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'multiple_matches' => true,
        ]);
        $response->assertJsonCount(2, 'matches');

        // Test that selecting specific booking_id retrieves that exact booking
        $selectResponse = $this->actingAs($this->admin)->postJson(route('admin.bookings.scan'), [
            'booking_id' => $bookingToday->id,
        ]);

        $selectResponse->assertOk();
        $selectResponse->assertJson([
            'success' => true,
            'booking' => [
                'id' => $bookingToday->id,
                'customer_name' => 'Siti Nurhaliza',
            ],
        ]);
    }

    public function test_admin_can_cancel_pending_booking(): void
    {
        $booking = $this->createBooking([
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $response->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_admin_cannot_cancel_confirmed_or_paid_booking(): void
    {
        $booking = $this->createBooking([
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $response->assertSessionHas('error');
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        // AJAX request check
        $ajaxResponse = $this->actingAs($this->admin)->patchJson(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CANCELLED,
        ]);
        $ajaxResponse->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_bulk_cancel_skips_confirmed_bookings_and_cancels_pending(): void
    {
        $bPending = $this->createBooking([
            'status' => Booking::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);
        $bConfirmed = $this->createBooking([
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.bookings.bulk'), [
            'ids' => [$bPending->id, $bConfirmed->id],
            'action' => 'cancel',
        ]);

        $response->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $bPending->fresh()->status);
        $this->assertSame(Booking::STATUS_CONFIRMED, $bConfirmed->fresh()->status);
    }
}
