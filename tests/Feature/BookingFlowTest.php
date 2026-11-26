<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private Court $court;

    private string $date;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VenueSeeder::class);
        $this->court = Venue::where('slug', 'arena-futsal-pro-surabaya')->first()->courts->first();
        $this->date = now()->addDay()->toDateString();
    }

    /** @return array<string, mixed> */
    private function payload(array $override = []): array
    {
        return array_merge([
            'court_id' => $this->court->id,
            'date' => $this->date,
            'start_hour' => 19,
            'duration' => 2,
            'customer_name' => 'Andi Pratama',
            'customer_phone' => '0812-3456-7890',
            'customer_email' => 'andi@example.test',
            'notes' => 'Datang 10 orang',
            'agree' => '1',
        ], $override);
    }

    public function test_checkout_page_shows_summary_for_a_free_slot(): void
    {
        $this->get(route('booking.checkout', ['court_id' => $this->court->id, 'date' => $this->date, 'start_hour' => 19, 'duration' => 2]))
            ->assertOk()
            ->assertSee('Lengkapi data pemesan')
            ->assertSee('Lapangan 1 (Interlock Pro)')
            ->assertSee('19:00 – 21:00')
            ->assertSee('Rp 240.000');
    }

    public function test_checkout_rejects_incomplete_or_past_selection(): void
    {
        $this->get(route('booking.checkout', ['court_id' => 99999, 'date' => 'abc']))->assertRedirect(route('venues.index'));
        $this->get(route('booking.checkout', ['court_id' => $this->court->id, 'date' => now()->subDay()->toDateString(), 'start_hour' => 19, 'duration' => 1]))
            ->assertRedirect(route('venues.index'));
    }

    public function test_checkout_rejects_slot_outside_opening_hours(): void
    {
        // Venue tutup 23:00: mulai 22:00 selama 2 jam melewati jam tutup
        $this->get(route('booking.checkout', ['court_id' => $this->court->id, 'date' => $this->date, 'start_hour' => 22, 'duration' => 2]))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_guest_can_create_a_pending_booking_and_see_status_page(): void
    {
        $response = $this->post(route('booking.store'), $this->payload());

        $booking = Booking::firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertSame(240000, (int) $booking->total_amount);
        $this->assertSame('08123456789'.'0', $booking->customer_phone); // spasi/strip dibersihkan
        $this->assertSame('19:00:00', $booking->start_time);
        $this->assertSame('21:00:00', $booking->end_time);
        $this->assertNull($booking->user_id);
        $this->assertTrue($booking->expires_at->isFuture());

        $response->assertRedirect(URL::signedRoute('booking.show', ['booking' => $booking->code]));

        $this->get(URL::signedRoute('booking.show', ['booking' => $booking->code]))
            ->assertOk()
            ->assertSee($booking->code)
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Andi Pratama')
            ->assertSee('Rp 240.000');
    }

    public function test_status_page_requires_a_signed_url(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();

        $this->get('/booking/'.$booking->code)->assertForbidden();
    }

    public function test_booking_validation_errors(): void
    {
        $this->from(route('booking.checkout'))
            ->post(route('booking.store'), $this->payload(['customer_phone' => '12345', 'agree' => null, 'customer_email' => 'bukan-email', 'customer_name' => 'Al']))
            ->assertSessionHasErrors(['customer_phone', 'agree', 'customer_email', 'customer_name']);

        $this->assertSame(0, Booking::count());
    }

    public function test_same_slot_cannot_be_booked_twice(): void
    {
        $this->post(route('booking.store'), $this->payload())->assertRedirect();
        $this->assertSame(1, Booking::count());

        $second = $this->post(route('booking.store'), $this->payload(['customer_name' => 'Budi Santoso', 'customer_phone' => '081111111111']));

        $second->assertRedirect()->assertSessionHas('error');
        $this->assertSame(1, Booking::count());
    }

    public function test_overlapping_ranges_are_blocked_but_adjacent_ranges_are_allowed(): void
    {
        $this->post(route('booking.store'), $this->payload(['start_hour' => 19, 'duration' => 2]));

        // 20:00-21:00 beririsan dengan 19:00-21:00
        $this->post(route('booking.store'), $this->payload(['start_hour' => 20, 'duration' => 1]))->assertSessionHas('error');
        // 18:00-20:00 beririsan di jam 19
        $this->post(route('booking.store'), $this->payload(['start_hour' => 18, 'duration' => 2]))->assertSessionHas('error');
        $this->assertSame(1, Booking::count());

        // 21:00-22:00 tepat setelahnya: boleh
        $this->post(route('booking.store'), $this->payload(['start_hour' => 21, 'duration' => 1]))->assertSessionMissing('error');
        // lapangan lain pada jam yang sama: boleh
        $other = Venue::where('slug', 'arena-futsal-pro-surabaya')->first()->courts->last();
        $this->post(route('booking.store'), $this->payload(['court_id' => $other->id, 'start_hour' => 19, 'duration' => 2]))->assertSessionMissing('error');

        $this->assertSame(3, Booking::count());
    }

    public function test_pending_booking_frees_the_slot_after_it_expires(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();

        $this->post(route('booking.store'), $this->payload(['customer_name' => 'Budi Santoso']))->assertSessionHas('error');

        $booking->update(['expires_at' => now()->subMinute()]);

        $this->post(route('booking.store'), $this->payload(['customer_name' => 'Budi Santoso']))->assertSessionMissing('error');
        $this->assertSame(2, Booking::count());
        $this->assertSame('cancelled', $booking->fresh()->displayStatus());
    }

    public function test_cancelling_a_booking_releases_the_slot(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();

        $this->post(URL::signedRoute('booking.cancel', ['booking' => $booking->code]))->assertRedirect();

        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->post(route('booking.store'), $this->payload(['customer_name' => 'Budi Santoso']))->assertSessionMissing('error');
    }

    public function test_confirmed_booking_cannot_be_cancelled(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();
        $booking->update(['status' => Booking::STATUS_CONFIRMED]);

        $this->assertFalse($booking->canBeCancelled());

        $this->post(URL::signedRoute('booking.cancel', ['booking' => $booking->code]))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_cancel_requires_a_signed_url(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();

        $this->post('/booking/'.$booking->code.'/cancel')->assertForbidden();
        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_lookup_finds_booking_by_code_and_phone(): void
    {
        $this->post(route('booking.store'), $this->payload());
        $booking = Booking::firstOrFail();

        $this->get(route('booking.lookup'))->assertOk()->assertSee('Cek pesanan');

        $this->post(route('booking.find'), ['code' => strtolower($booking->code), 'phone' => '0812 3456 7890'])
            ->assertRedirect(URL::signedRoute('booking.show', ['booking' => $booking->code]));

        $this->post(route('booking.find'), ['code' => $booking->code, 'phone' => '089999999999'])
            ->assertSessionHasErrors('code');
    }

    public function test_logged_in_user_gets_the_booking_linked_to_their_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('booking.store'), $this->payload());

        $this->assertSame($user->id, Booking::firstOrFail()->user_id);
    }

    public function test_admin_overview_uses_real_bookings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->post(route('booking.store'), $this->payload());
        Booking::firstOrFail()->update(['status' => Booking::STATUS_CONFIRMED]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertSee('Arena Futsal Pro Surabaya')
            ->assertSee('Terkonfirmasi');
    }

    public function test_booking_beyond_the_window_is_rejected(): void
    {
        $far = now()->addDays(10)->toDateString();

        $this->get(route('booking.checkout', ['court_id' => $this->court->id, 'date' => $far, 'start_hour' => 19, 'duration' => 1]))
            ->assertRedirect(route('venues.index'));

        $this->post(route('booking.store'), $this->payload(['date' => $far]))->assertSessionHasErrors('date');
        $this->assertSame(0, Booking::count());

        // batas terakhir (hari ke-7) masih boleh
        $last = now()->addDays(6)->toDateString();
        $this->post(route('booking.store'), $this->payload(['date' => $last]))->assertSessionMissing('error');
        $this->assertSame(1, Booking::count());
    }
}
