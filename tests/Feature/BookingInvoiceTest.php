<?php

namespace Tests\Feature;

use App\Mail\BookingInvoiceMail;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Venue;
use App\Services\BookingService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingInvoiceTest extends TestCase
{
    use RefreshDatabase;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VenueSeeder::class);
        $court = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail()->courts->first();

        $this->booking = app(BookingService::class)->createBooking(
            $court, now()->addDay(), 19, 2,
            ['name' => 'Andi Pratama', 'phone' => '081234567890', 'email' => 'andi@example.test'],
        );
    }

    public function test_invoice_is_queued_once_when_booking_is_confirmed(): void
    {
        Mail::fake();

        $this->assertTrue(app(BookingService::class)->confirm($this->booking));

        Mail::assertQueued(BookingInvoiceMail::class, 1);
        Mail::assertQueued(BookingInvoiceMail::class, fn (BookingInvoiceMail $mail) => $mail->hasTo('andi@example.test') && $mail->booking->is($this->booking));
        $this->assertNotNull($this->booking->fresh()->invoice_sent_at);
    }

    public function test_invoice_is_not_resent_when_status_flips_back_to_confirmed(): void
    {
        Mail::fake();

        $this->booking->update(['status' => Booking::STATUS_CONFIRMED]);
        $this->booking->update(['status' => Booking::STATUS_CANCELLED]);
        $this->booking->update(['status' => Booking::STATUS_CONFIRMED]);

        Mail::assertQueued(BookingInvoiceMail::class, 1);
    }

    public function test_no_invoice_for_other_status_changes(): void
    {
        Mail::fake();

        $this->booking->update(['status' => Booking::STATUS_CANCELLED]);
        $this->booking->update(['notes' => 'catatan']);

        Mail::assertNothingQueued();
        $this->assertNull($this->booking->fresh()->invoice_sent_at);
    }

    public function test_failed_queueing_releases_the_marker_so_it_can_be_retried(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP down'));

        $this->booking->update(['status' => Booking::STATUS_CONFIRMED]);

        $this->assertSame(Booking::STATUS_CONFIRMED, $this->booking->fresh()->status);
        $this->assertNull($this->booking->fresh()->invoice_sent_at);
    }

    public function test_invoice_content_contains_booking_details_and_signed_ticket_link(): void
    {
        Payment::create([
            'booking_id' => $this->booking->id, 'order_id' => 'VY-TEST-1', 'amount' => $this->booking->total_amount,
            'status' => Payment::STATUS_PAID, 'payment_type' => 'qris', 'paid_at' => now(),
        ]);

        $mail = new BookingInvoiceMail($this->booking->fresh());
        $html = $mail->render();

        $this->assertSame("Invoice & E-Tiket {$this->booking->code} — VenYou", $mail->envelope()->subject);
        foreach ([$this->booking->code, 'Andi Pratama', 'Arena Futsal Sungkono', 'Rp '.number_format((int) $this->booking->total_amount, 0, ',', '.'), 'LUNAS'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
        $this->assertStringContainsString('/booking/'.$this->booking->code.'?signature=', $html);
        $mail->assertSeeInText($this->booking->code);
    }

    public function test_confirmation_through_payment_webhook_path_also_sends_invoice(): void
    {
        Mail::fake();

        // Jalur webhook memperbarui status langsung lewat model (bukan BookingService).
        $this->booking->update(['status' => Booking::STATUS_CONFIRMED]);

        Mail::assertQueued(BookingInvoiceMail::class, fn ($mail) => $mail->hasTo('andi@example.test'));
    }
}
