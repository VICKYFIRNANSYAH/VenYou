<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

/** Invoice dan E-Tiket yang dikirim ke pemesan setelah pembayaran terkonfirmasi. */
class BookingInvoiceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
        // Dikirim setelah transaksi database (webhook) selesai agar data yang dirender sudah final.
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice & E-Tiket {$this->booking->code} — VenYou",
            replyTo: config('venyou.support_email') ? [config('venyou.support_email')] : [],
        );
    }

    public function content(): Content
    {
        $booking = $this->booking->loadMissing('court.venue');
        $payment = $booking->payments()->where('status', Payment::STATUS_PAID)->latest('id')->first();

        return new Content(
            view: 'emails.booking-invoice',
            text: 'emails.booking-invoice-text',
            with: [
                'booking' => $booking,
                'court' => $booking->court,
                'venue' => $booking->court?->venue,
                'payment' => $payment,
                'paymentLabel' => $payment?->channelLabel() ?? 'Payment Gateway',
                'paidAt' => ($payment?->paid_at ?? now())->timezone(config('app.timezone')),
                'dateLabel' => $booking->booking_date->copy()->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'ticketUrl' => URL::signedRoute('booking.show', ['booking' => $booking->code]),
            ],
        );
    }
}
