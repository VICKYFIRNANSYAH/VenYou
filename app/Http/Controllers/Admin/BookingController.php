<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Venue;
use App\Services\BookingService;
use App\Support\Demo\DemoData;
use App\Support\Format;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        Booking::syncCompleted();

        $venues = Venue::orderBy('name')->get(['id', 'name']);

        $query = Booking::with(['court.venue', 'user'])->latest('id');

        // Filter Pencarian (kode, nama, hp, email)
        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Filter Status
        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        // Filter Venue
        if ($venueId = $request->input('venue_id')) {
            $query->whereHas('court', function ($q) use ($venueId) {
                $q->where('venue_id', $venueId);
            });
        }

        // Filter Tanggal Main
        if ($dateFilter = $request->input('date')) {
            if ($dateFilter === 'today') {
                $query->whereDate('booking_date', now()->toDateString());
            } elseif ($dateFilter === 'tomorrow') {
                $query->whereDate('booking_date', now()->addDay()->toDateString());
            } elseif ($dateFilter === 'this_week') {
                $query->whereBetween('booking_date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()]);
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
                $query->whereDate('booking_date', $dateFilter);
            }
        }

        $paginator = null;
        $rows = [];
        $isDemo = false;

        if (Booking::exists() || $request->hasAny(['search', 'status', 'venue_id', 'date'])) {
            $paginator = $query->paginate(15)->withQueryString();
            $rows = collect($paginator->items())->map(function (Booking $b) {
                $time = sprintf('%02d:00 – %02d:00', $b->startHour(), $b->endHour());

                return [
                    'id' => $b->id,
                    'code' => $b->code,
                    'customer' => $b->customer_name,
                    'customer_phone' => $b->customer_phone,
                    'customer_email' => $b->customer_email,
                    'venue' => $b->court?->venue?->name ?? 'Venue Dihapus',
                    'venue_id' => $b->court?->venue_id,
                    'court' => $b->court?->name ?? 'Lapangan Dihapus',
                    'date' => Carbon::parse($b->booking_date)->translatedFormat('d M Y'),
                    'raw_date' => Carbon::parse($b->booking_date)->toDateString(),
                    'time' => $time,
                    'duration' => $b->duration_hours,
                    'total' => $b->total_amount,
                    'status' => $b->displayStatus(),
                    'notes' => $b->notes,
                    'is_expired' => $b->isExpired(),
                    'checked_in_at' => $b->status === Booking::STATUS_CHECKED ? $b->updated_at->translatedFormat('d M Y, H:i') : null,
                ];
            })->all();
        } elseif (! $request->hasAny(['search', 'status', 'venue_id', 'date']) && config('venyou.demo_data', true)) {
            $demo = DemoData::preview(fn () => DemoData::bookings(10));
            $rows = collect($demo)->values()->map(function ($b, $idx) {
                $b['id'] = $idx + 1;
                $b['customer_phone'] = $b['customer_phone'] ?? '08123456789';
                $b['customer_email'] = $b['customer_email'] ?? 'customer@example.com';
                $b['duration'] = $b['duration'] ?? 1;
                $b['notes'] = $b['notes'] ?? null;
                $b['checked_in_at'] = $b['checked_in_at'] ?? null;

                return $b;
            })->all();
            $isDemo = true;
        }

        // Hitung statistik ringkas per status (untuk tab navigasi gaya portal)
        $stats = [
            'total' => Booking::count(),
            'checked' => Booking::where('status', Booking::STATUS_CHECKED)->count(),
            'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'cancelled' => Booking::where('status', Booking::STATUS_CANCELLED)->count(),
            'today' => Booking::whereDate('booking_date', now()->toDateString())->count(),
        ];

        return view('admin.bookings.index', [
            'rows' => $rows,
            'paginator' => $paginator,
            'venues' => $venues,
            'stats' => $stats,
            'isDemo' => $isDemo,
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'venue_id' => $request->input('venue_id', ''),
                'date' => $request->input('date', ''),
            ],
        ]);
    }

    /**
     * Endpoint API untuk Scanner QR / Barcode Check-in Cepat.
     */
    public function scan(Request $request): JsonResponse
    {
        $input = trim((string) $request->input('code', ''));
        if (! $input) {
            return response()->json([
                'success' => false,
                'message' => 'Kode booking atau QR code tidak boleh kosong.',
            ], 422);
        }

        // Ekstrak kode booking jika input berupa URL lengkap (misal: https://venyou.test/booking/VY-261124-ABCDE)
        if (preg_match('/VY-\d{6}-[A-Za-z0-9]+/i', $input, $matches)) {
            $code = Str::upper($matches[0]);
        } else {
            $code = Str::upper($input);
        }

        $booking = Booking::with(['court.venue', 'user'])->where('code', $code)->first();

        if (! $booking) {
            return response()->json([
                'success' => false,
                'message' => "Tiket reservasi dengan kode \"{$code}\" tidak ditemukan di sistem.",
            ], 404);
        }

        $timeRange = sprintf('%02d:00 – %02d:00 WIB', $booking->startHour(), $booking->endHour());
        $dateFormatted = Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y');

        $bookingData = [
            'id' => $booking->id,
            'code' => $booking->code,
            'customer_name' => $booking->customer_name,
            'customer_phone' => $booking->customer_phone,
            'customer_email' => $booking->customer_email,
            'venue_name' => $booking->court?->venue?->name ?? '-',
            'court_name' => $booking->court?->name ?? '-',
            'sport' => ucfirst($booking->court?->venue?->sport ?? '-'),
            'date_formatted' => $dateFormatted,
            'time_range' => $timeRange,
            'duration_hours' => $booking->duration_hours,
            'total_amount' => $booking->total_amount,
            'total_formatted' => Format::rupiah($booking->total_amount),
            'status' => $booking->status,
            'is_paid' => in_array($booking->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED], true),
        ];

        // 1. Jika tiket sudah pernah check-in sebelumnya / sedang bermain
        if ($booking->status === Booking::STATUS_CHECKED) {
            if ($booking->isPastEndTime()) {
                $booking->update(['status' => Booking::STATUS_COMPLETED]);

                return response()->json([
                    'success' => false,
                    'status' => 'completed',
                    'can_checkin' => false,
                    'message' => 'Reservasi ini telah selesai digunakan sebelumnya.',
                    'booking' => $bookingData,
                ], 400);
            }

            return response()->json([
                'success' => true,
                'status' => 'already_checked',
                'can_checkin' => false,
                'message' => 'PERINGATAN: Tiket ini SUDAH CHECK-IN sebelumnya pada '.$booking->updated_at->translatedFormat('H:i').' WIB. Pemain sedang bermain di lapangan.',
                'booking' => $bookingData,
            ]);
        }

        // 2. Jika tiket sudah selesai main
        if ($booking->status === Booking::STATUS_COMPLETED) {
            return response()->json([
                'success' => false,
                'status' => 'completed',
                'can_checkin' => false,
                'message' => 'Reservasi ini telah selesai digunakan sebelumnya.',
                'booking' => $bookingData,
            ], 400);
        }

        // 3. Jika tiket dibatalkan atau kedaluwarsa
        if ($booking->status === Booking::STATUS_CANCELLED || $booking->isExpired()) {
            return response()->json([
                'success' => false,
                'status' => 'cancelled',
                'can_checkin' => false,
                'message' => 'TIKET TIDAK VALID: Reservasi ini telah dibatalkan atau kedaluwarsa.',
                'booking' => $bookingData,
            ], 400);
        }

        // 4. Jika status masih pending (belum bayar)
        if ($booking->status === Booking::STATUS_PENDING) {
            return response()->json([
                'success' => false,
                'status' => 'pending',
                'can_checkin' => false,
                'message' => 'TIKET BELUM LUNAS: Pembayaran belum diselesaikan melalui payment gateway.',
                'booking' => $bookingData,
            ], 400);
        }

        // 5. Tiket Confirmed (Lunas via Payment Gateway) -> Siap Check-in
        if ($booking->status === Booking::STATUS_CONFIRMED) {
            // Jika admin mengaktifkan centang "Auto Check-in saat scan"
            if ($request->boolean('auto_checkin')) {
                $this->bookingService->checkIn($booking);
                $bookingData['status'] = Booking::STATUS_CHECKED;

                return response()->json([
                    'success' => true,
                    'status' => 'checked',
                    'can_checkin' => false,
                    'message' => "✓ Check-in BERHASIL! {$booking->customer_name} telah diverifikasi masuk lapangan.",
                    'booking' => $bookingData,
                ]);
            }

            return response()->json([
                'success' => true,
                'status' => 'confirmed',
                'can_checkin' => true,
                'message' => '✓ Tiket VALID & LUNAS! Siap untuk check-in masuk lapangan.',
                'booking' => $bookingData,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Status tiket tidak valid untuk check-in.',
        ], 400);
    }

    /**
     * Ubah status reservasi individual (check-in, selesai, batalkan, konfirmasi).
     */
    public function updateStatus(Request $request, Booking $booking): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:checked,completed,cancelled,confirmed'],
        ]);

        $newStatus = $validated['status'];

        switch ($newStatus) {
            case Booking::STATUS_CHECKED:
                $this->bookingService->checkIn($booking);
                $msg = "Reservasi {$booking->code} berhasil diverifikasi. Pemain resmi masuk lapangan.";
                break;

            case Booking::STATUS_COMPLETED:
                $this->bookingService->complete($booking);
                $msg = "Reservasi {$booking->code} ditandai selesai bermain.";
                break;

            case Booking::STATUS_CANCELLED:
                $this->bookingService->cancel($booking);
                $msg = "Reservasi {$booking->code} telah dibatalkan.";
                break;

            case Booking::STATUS_CONFIRMED:
                $this->bookingService->confirm($booking);
                $msg = "Reservasi {$booking->code} berhasil dikonfirmasi (Lunas).";
                break;

            default:
                $msg = 'Status reservasi berhasil diperbarui.';
                break;
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'status' => $booking->fresh()->status,
                'booking' => [
                    'id' => $booking->id,
                    'code' => $booking->code,
                    'status' => $booking->fresh()->status,
                ],
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Aksi massal (bulk action) pada reservasi terpilih.
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:bookings,id'],
            'action' => ['required', 'string', 'in:checkin,complete,cancel'],
        ]);

        $bookings = Booking::whereIn('id', $validated['ids'])->get();
        $count = $bookings->count();

        switch ($validated['action']) {
            case 'checkin':
                foreach ($bookings as $b) {
                    $this->bookingService->checkIn($b);
                }

                return back()->with('success', "{$count} reservasi berhasil di-check in.");

            case 'complete':
                foreach ($bookings as $b) {
                    $this->bookingService->complete($b);
                }

                return back()->with('success', "{$count} reservasi ditandai selesai.");

            case 'cancel':
                foreach ($bookings as $b) {
                    $this->bookingService->cancel($b);
                }

                return back()->with('success', "{$count} reservasi berhasil dibatalkan.");
        }

        return back();
    }
}
