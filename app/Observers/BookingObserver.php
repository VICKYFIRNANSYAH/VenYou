<?php

namespace App\Observers;

use App\Mail\BookingInvoiceMail;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Kirim invoice sekali saja ketika booking berpindah ke status "confirmed" (webhook pembayaran maupun konfirmasi admin). */
class BookingObserver
{
    public function updated(Booking $booking): void
    {
        if (! $booking->wasChanged('status') || $booking->status !== Booking::STATUS_CONFIRMED || ! $booking->customer_email) {
            return;
        }

        // Klaim atomik: hanya satu proses yang berhasil menandai invoice terkirim.
        $claimed = Booking::whereKey($booking->id)->whereNull('invoice_sent_at')->update(['invoice_sent_at' => now()]);
        if ($claimed === 0) {
            return;
        }

        try {
            Mail::to($booking->customer_email)->queue(new BookingInvoiceMail($booking));
        } catch (Throwable $e) {
            Booking::whereKey($booking->id)->update(['invoice_sent_at' => null]);
            Log::warning('Invoice booking gagal diantrekan', ['booking' => $booking->code, 'error' => $e->getMessage()]);
        }
    }
}
