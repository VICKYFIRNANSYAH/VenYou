<?php

namespace App\Http\Controllers;

use App\Exceptions\SlotUnavailableException;
use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\FindBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Court;
use App\Services\BookingService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Alur pemesanan: ringkasan & data pemesan -> pesanan dibuat (menunggu bayar) -> halaman status.
 * Pemesan tamu tidak perlu login; halaman status dilindungi tautan bertanda tangan (signed URL).
 */
class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookings) {}

    /** Ringkasan pesanan + formulir data pemesan. */
    public function checkout(CheckoutRequest $request): View|RedirectResponse
    {
        $court = Court::with('venue')->findOrFail($request->integer('court_id'));
        $date = CarbonImmutable::parse($request->input('date'));
        $start = $request->integer('start_hour');
        $duration = $request->integer('duration');

        if (! $this->isSlotFree($court, $date, $start, $duration)) {
            return redirect()
                ->route('venues.show', ['venue' => $court->venue->slug, 'date' => $date->toDateString(), 'duration' => $duration])
                ->with('error', 'Slot yang kamu pilih sudah tidak tersedia. Silakan pilih jam lain.');
        }

        return view('booking.checkout', [
            'court' => $court,
            'venue' => $court->venue,
            'date' => $date,
            'start' => $start,
            'duration' => $duration,
            'total' => $court->price_per_hour * $duration,
            'holdMinutes' => (int) config('venyou.booking_hold_minutes', 30),
            'user' => auth()->user(),
        ]);
    }

    /** Buat pesanan (status menunggu pembayaran) dan arahkan ke halaman status. */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $court = Court::with('venue')->findOrFail($request->integer('court_id'));
        $date = CarbonImmutable::parse($request->input('date'));

        try {
            $booking = $this->bookings->createBooking(
                $court,
                $date,
                $request->integer('start_hour'),
                $request->integer('duration'),
                [
                    'name' => $request->input('customer_name'),
                    'phone' => $request->input('customer_phone'),
                    'email' => $request->input('customer_email'),
                    'notes' => $request->input('notes'),
                ],
                auth()->id(),
            );
        } catch (SlotUnavailableException $e) {
            return redirect()
                ->route('venues.show', ['venue' => $court->venue->slug, 'date' => $date->toDateString(), 'duration' => $request->integer('duration')])
                ->with('error', $e->getMessage());
        }

        return redirect(URL::signedRoute('booking.show', ['booking' => $booking->code]))
            ->with('success', 'Pesanan berhasil dibuat! Slot kamu ditahan, selesaikan pembayaran sebelum batas waktu.');
    }

    /** Halaman status pesanan (tautan bertanda tangan). */
    public function show(Booking $booking): View
    {
        $booking->load('court.venue');

        return view('booking.show', [
            'booking' => $booking,
            'court' => $booking->court,
            'venue' => $booking->court->venue,
            'status' => $booking->displayStatus(),
        ]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $cancelled = $this->bookings->cancel($booking);

        return redirect(URL::signedRoute('booking.show', ['booking' => $booking->code]))
            ->with($cancelled ? 'success' : 'error', $cancelled
                ? 'Pesanan dibatalkan. Slot kembali tersedia untuk pemain lain.'
                : 'Pesanan ini sudah tidak dapat dibatalkan karena telah dibayar atau batas waktu telah berakhir.');
    }

    /** Form "Cek Pesanan" untuk pemesan tamu. */
    public function lookup(): View
    {
        return view('booking.lookup');
    }

    public function find(FindBookingRequest $request): RedirectResponse
    {
        $booking = Booking::query()
            ->where('code', $request->input('code'))
            ->where('customer_phone', $request->input('phone'))
            ->first();

        if (! $booking) {
            return back()->withInput($request->only('code'))
                ->withErrors(['code' => 'Pesanan tidak ditemukan. Periksa kembali kode booking dan nomor WhatsApp.']);
        }

        // Pemesan yang sudah login membuktikan kepemilikan lewat kode + nomor WhatsApp: tautkan ke akunnya.
        if ($booking->user_id === null && auth()->check()) {
            $booking->update(['user_id' => auth()->id()]);
        }

        return redirect(URL::signedRoute('booking.show', ['booking' => $booking->code]));
    }

    private function isSlotFree(Court $court, CarbonImmutable $date, int $start, int $duration): bool
    {
        $occupied = $this->bookings->occupiedHours([$court->id], $date)[$court->id] ?? [];

        return $court->is_active
            && $court->venue->is_active
            && $this->bookings->slotState($court->venue, $date, $start, $duration, $occupied) === BookingService::STATE_AVAILABLE;
    }
}
