<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class ExpirePendingBookingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:expire-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan pesanan pending yang telah melewati batas waktu pembayaran';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $holdMinutes = (int) config('venyou.booking_hold_minutes', 30);

        $expiredBookings = Booking::where('status', Booking::STATUS_PENDING)
            ->where(function ($query) use ($holdMinutes) {
                $query->where(function ($q) {
                    $q->whereNotNull('expires_at')
                        ->where('expires_at', '<=', now());
                })->orWhere(function ($q) use ($holdMinutes) {
                    $q->whereNull('expires_at')
                        ->where('created_at', '<=', now()->subMinutes($holdMinutes));
                });
            })
            ->get();

        $count = $expiredBookings->count();

        foreach ($expiredBookings as $booking) {
            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'notes' => $booking->notes ? $booking->notes.' | Dibatalkan otomatis (lewat batas bayar)' : 'Dibatalkan otomatis karena melewati batas waktu pembayaran.',
            ]);
        }

        $this->info("Berhasil membatalkan {$count} pesanan kedaluwarsa.");

        return self::SUCCESS;
    }
}
