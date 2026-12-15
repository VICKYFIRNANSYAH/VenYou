<?php

namespace App\Services;

use App\Exceptions\SlotUnavailableException;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Inti sistem reservasi: ketersediaan slot per jam, pembuatan booking tanpa dobel-pesan, dan pembatalan.
 *
 * Aturan:
 *  - Slot berukuran 1 jam; pesanan boleh 1-4 jam berurutan.
 *  - Slot dianggap terpakai bila ada booking confirmed/checked/completed, atau pending yang belum kedaluwarsa.
 *  - Pesanan pending menahan slot selama config('venyou.booking_hold_minutes'); lewat itu slot terbuka lagi.
 */
class BookingService
{
    public const STATE_AVAILABLE = 'available';

    public const STATE_BOOKED = 'booked';

    public const STATE_PAST = 'past';

    public const STATE_CLOSED = 'closed';

    /**
     * Jam yang sudah terpakai per lapangan pada tanggal tertentu.
     *
     * @param  array<int, int>  $courtIds
     * @return array<int, array<int, int>> [court_id => [jam, jam, ...]]
     */
    public function occupiedHours(array $courtIds, CarbonInterface $date): array
    {
        $result = array_fill_keys($courtIds, []);

        if ($courtIds === []) {
            return $result;
        }

        Booking::query()
            ->blocking()
            ->whereIn('court_id', $courtIds)
            ->whereDate('booking_date', $date->toDateString())
            ->get(['court_id', 'start_time', 'duration_hours'])
            ->each(function (Booking $booking) use (&$result) {
                foreach (range($booking->startHour(), $booking->endHour() - 1) as $hour) {
                    $result[$booking->court_id][$hour] = $hour;
                }
            });

        return array_map(fn (array $hours) => array_values($hours), $result);
    }

    /** Apakah seluruh jam pesanan ini masih kosong (tidak dipakai pesanan lain yang aktif)? */
    public function slotIsFree(Booking $booking): bool
    {
        $occupied = $this->occupiedHours([$booking->court_id], $booking->booking_date)[$booking->court_id] ?? [];

        return array_intersect(range($booking->startHour(), $booking->endHour() - 1), $occupied) === [];
    }

    /**
     * Status satu jam mulai untuk durasi tertentu: available | booked | past | closed.
     *
     * @param  array<int, int>  $occupied  jam terpakai pada lapangan tersebut
     */
    public function slotState(Venue $venue, CarbonInterface $date, int $hour, int $duration, array $occupied): string
    {
        if ($hour < $venue->open_hour || $hour + $duration > $venue->close_hour) {
            return self::STATE_CLOSED;
        }

        if ($date->isToday() && $hour <= now()->hour) {
            return self::STATE_PAST;
        }

        foreach (range($hour, $hour + $duration - 1) as $h) {
            if (in_array($h, $occupied, true)) {
                return self::STATE_BOOKED;
            }
        }

        return self::STATE_AVAILABLE;
    }

    /**
     * Grid slot per lapangan untuk halaman detail venue.
     *
     * @return array<int, array{court: Court, slots: array<int, array{hour: int, label: string, state: string}>, available: int}>
     */
    public function slotGrid(Venue $venue, CarbonInterface $date, int $duration): array
    {
        $courts = $venue->courts;
        $occupied = $this->occupiedHours($courts->pluck('id')->all(), $date);

        return $courts->map(function (Court $court) use ($venue, $date, $duration, $occupied) {
            $slots = [];
            for ($hour = $venue->open_hour; $hour < $venue->close_hour; $hour++) {
                $slots[] = [
                    'hour' => $hour,
                    'label' => sprintf('%02d:00', $hour),
                    'state' => $this->slotState($venue, $date, $hour, $duration, $occupied[$court->id] ?? []),
                ];
            }

            return [
                'court' => $court,
                'slots' => $slots,
                'available' => count(array_filter($slots, fn ($s) => $s['state'] === self::STATE_AVAILABLE)),
            ];
        })->all();
    }

    /**
     * Ringkasan ketersediaan venue untuk kartu katalog.
     *
     * @return array{courts_total: int, courts_free: int, free_hours: array<int, int>}
     */
    public function venueAvailability(Venue $venue, CarbonInterface $date, int $startHour, int $duration): array
    {
        $courts = $venue->courts;
        $occupied = $this->occupiedHours($courts->pluck('id')->all(), $date);

        $courtsFree = 0;
        $freeHours = [];

        foreach ($courts as $court) {
            $taken = $occupied[$court->id] ?? [];

            if ($this->slotState($venue, $date, $startHour, $duration, $taken) === self::STATE_AVAILABLE) {
                $courtsFree++;
            }

            for ($hour = $venue->open_hour; $hour < $venue->close_hour; $hour++) {
                if ($this->slotState($venue, $date, $hour, $duration, $taken) === self::STATE_AVAILABLE) {
                    $freeHours[$hour] = $hour;
                }
            }
        }

        ksort($freeHours);

        return [
            'courts_total' => $courts->count(),
            'courts_free' => $courtsFree,
            'free_hours' => array_values($freeHours),
        ];
    }

    /**
     * Pilihan awal untuk halaman detail: lapangan pertama yang kosong pada jam & durasi yang dipilih di katalog.
     *
     * @return array{court_id: int, start: int, duration: int}|null
     */
    public function preselect(Venue $venue, CarbonInterface $date, int $startHour, int $duration): ?array
    {
        $occupied = $this->occupiedHours($venue->courts->pluck('id')->all(), $date);

        foreach ($venue->courts as $court) {
            if ($this->slotState($venue, $date, $startHour, $duration, $occupied[$court->id] ?? []) === self::STATE_AVAILABLE) {
                return ['court_id' => $court->id, 'start' => $startHour, 'duration' => $duration];
            }
        }

        return null;
    }

    /**
     * Buat booking baru. Dibungkus transaksi + kunci baris lapangan agar dua pemesan
     * tidak bisa mengambil slot yang sama secara bersamaan.
     *
     * @param  array{name: string, phone: string, email: string, notes?: string|null}  $customer
     *
     * @throws SlotUnavailableException
     */
    public function createBooking(Court $court, CarbonInterface $date, int $startHour, int $duration, array $customer, ?int $userId = null): Booking
    {
        return DB::transaction(function () use ($court, $date, $startHour, $duration, $customer, $userId) {
            $locked = Court::query()->with('venue')->lockForUpdate()->findOrFail($court->id);

            if (! $locked->is_active || ! $locked->venue->is_active || ! $locked->venue->isBookable()) {
                throw new SlotUnavailableException('Lapangan ini sedang tidak menerima pemesanan.');
            }

            if ($date->isAfter(now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->endOfDay())) {
                throw new SlotUnavailableException('Pemesanan hanya bisa untuk '.config('venyou.booking_window_days', 7).' hari ke depan.');
            }

            $occupied = $this->occupiedHours([$locked->id], $date)[$locked->id] ?? [];

            if ($this->slotState($locked->venue, $date, $startHour, $duration, $occupied) !== self::STATE_AVAILABLE) {
                throw new SlotUnavailableException;
            }

            // Tautkan ke akun HANYA bila pemesan sedang login. Mencocokkan email saja memungkinkan orang lain
            // menaruh pesanan di akun korban (email tidak diverifikasi).
            $effectiveUserId = $userId;

            // Cegah penimbunan slot: satu nomor/email hanya boleh punya beberapa pesanan menunggu bayar sekaligus.
            $maxPending = (int) config('venyou.max_pending_per_customer', 3);
            $pendingNow = Booking::query()
                ->where('status', Booking::STATUS_PENDING)
                ->where('expires_at', '>', now())
                ->where(fn ($q) => $q->where('customer_phone', $customer['phone'])->orWhere('customer_email', $customer['email']))
                ->count();
            if ($pendingNow >= $maxPending) {
                throw new SlotUnavailableException("Kamu masih punya {$pendingNow} pesanan yang menunggu pembayaran. Selesaikan atau batalkan dulu sebelum memesan lagi.");
            }

            $booking = Booking::create([
                'code' => $this->generateCode(),
                'user_id' => $effectiveUserId,
                'court_id' => $locked->id,
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'],
                'customer_email' => $customer['email'],
                'booking_date' => $date->toDateString(),
                'start_time' => sprintf('%02d:00:00', $startHour),
                'end_time' => sprintf('%02d:00:00', $startHour + $duration),
                'duration_hours' => $duration,
                'total_amount' => $locked->price_per_hour * $duration,
                'status' => Booking::STATUS_PENDING,
                'expires_at' => now()->addMinutes((int) config('venyou.booking_hold_minutes', 30)),
                'notes' => $customer['notes'] ?? null,
            ]);

            ActivityLog::log(
                action: 'membuat reservasi baru',
                target: "{$booking->code} · {$booking->customer_name} ({$locked->venue->name})",
                tone: 'brand',
                icon: 'calendar-check',
                actor: $userId ? User::find($userId) : null
            );

            return $booking;
        });
    }

    /** Batalkan pesanan; slot otomatis terbuka kembali. */
    public function cancel(Booking $booking): bool
    {
        if (! $booking->canBeCancelled()) {
            return false;
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        ActivityLog::log('membatalkan reservasi', $booking->code, 'danger', 'x');

        return true;
    }

    /** Check-in pesanan saat pemesan tiba di venue. */
    public function checkIn(Booking $booking): bool
    {
        if ($booking->status === Booking::STATUS_CHECKED) {
            return true;
        }

        if ($booking->status !== Booking::STATUS_CONFIRMED) {
            return false;
        }

        $booking->update([
            'status' => Booking::STATUS_CHECKED,
        ]);

        ActivityLog::log('melakukan check-in via QR', $booking->code, 'brand', 'qr');

        return true;
    }

    /** Tandai pesanan telah selesai digunakan. */
    public function complete(Booking $booking): bool
    {
        if (in_array($booking->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED], true)) {
            $booking->update([
                'status' => Booking::STATUS_COMPLETED,
            ]);

            ActivityLog::log('menandai reservasi selesai', $booking->code, 'success', 'check-circle');

            return true;
        }

        return false;
    }

    /** Konfirmasi pesanan (misal pembayaran sukses via payment gateway). */
    public function confirm(Booking $booking): bool
    {
        if ($booking->status === Booking::STATUS_PENDING && ! $booking->isExpired()) {
            $booking->update([
                'status' => Booking::STATUS_CONFIRMED,
            ]);

            ActivityLog::log('mengonfirmasi pembayaran lunas', $booking->code, 'success', 'check-circle');

            return true;
        }

        return false;
    }

    private function generateCode(): string
    {
        do {
            $code = 'VY-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Booking::where('code', $code)->exists());

        return $code;
    }
}
