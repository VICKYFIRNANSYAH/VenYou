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
        $bookingId = $request->input('booking_id');

        if (! $input && ! $bookingId) {
            return response()->json([
                'success' => false,
                'message' => 'Kode booking, nama pemesan, atau nomor telepon tidak boleh kosong.',
            ], 422);
        }

        // Ekstrak kode booking jika input berupa URL lengkap (misal: https://venyou.test/booking/VY-261124-ABCDE)
        if (preg_match('/VY-\d{6}-[A-Za-z0-9]+/i', $input, $matches)) {
            $code = Str::upper($matches[0]);
        } else {
            $code = Str::upper($input);
        }

        $booking = null;

        // 1. Prioritas ID spesifik jika penjaga lapangan memilih langsung dari daftar hasil pencarian nama
        if ($bookingId) {
            $booking = Booking::with(['court.venue', 'user'])->find($bookingId);
        }
        // 2. Prioritas kode booking persis
        elseif ($matchedByCode = Booking::with(['court.venue', 'user'])->where('code', $code)->first()) {
            $booking = $matchedByCode;
        }
        // 3. Pencarian fleksibel untuk pelanggan (baik tamu tanpa login maupun member) berdasarkan nama pemesan, no. telepon, atau akun
        else {
            $candidates = Booking::with(['court.venue', 'user'])
                ->where(function ($q) use ($input) {
                    $q->where('customer_name', 'like', "%{$input}%")
                        ->orWhere('customer_phone', 'like', "%{$input}%")
                        ->orWhere('code', 'like', "%{$input}%")
                        ->orWhereHas('user', function ($uq) use ($input) {
                            $uq->where('name', 'like', "%{$input}%")
                                ->orWhere('phone', 'like', "%{$input}%");
                        });
                })
                ->orderByRaw('CASE WHEN booking_date = ? THEN 0 ELSE 1 END', [Carbon::today()->toDateString()])
                ->orderByRaw("CASE WHEN status IN ('confirmed', 'checked') THEN 0 ELSE 1 END")
                ->latest('booking_date')
                ->latest('start_time')
                ->limit(10)
                ->get();

            if ($candidates->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => "Data reservasi dengan nama, nomor telepon, atau kode \"{$input}\" tidak ditemukan di sistem.",
                ], 404);
            }

            if ($candidates->count() === 1) {
                $booking = $candidates->first();
            } else {
                $statusLabels = [
                    Booking::STATUS_CONFIRMED => 'Terkonfirmasi (Siap Main)',
                    Booking::STATUS_CHECKED => 'Sedang Main (Checked-in)',
                    Booking::STATUS_COMPLETED => 'Selesai',
                    Booking::STATUS_PENDING => 'Menunggu Pembayaran',
                    Booking::STATUS_CANCELLED => 'Dibatalkan',
                ];

                $matchesList = $candidates->map(function ($item) use ($statusLabels) {
                    $timeRange = sprintf('%02d:00 – %02d:00 WIB', $item->startHour(), $item->endHour());
                    $dateFormatted = Carbon::parse($item->booking_date)->translatedFormat('l, d F Y');
                    $isToday = $item->booking_date && Carbon::parse($item->booking_date)->isToday();

                    return [
                        'id' => $item->id,
                        'code' => $item->code,
                        'customer_name' => $item->customer_name ?: ($item->user?->name ?? 'Tamu'),
                        'customer_phone' => $item->customer_phone ?: ($item->user?->phone ?? '-'),
                        'venue_name' => $item->court?->venue?->name ?? '-',
                        'court_name' => $item->court?->name ?? '-',
                        'date_formatted' => $dateFormatted,
                        'time_range' => $timeRange,
                        'duration_hours' => $item->duration_hours,
                        'total_formatted' => Format::rupiah($item->total_amount),
                        'status' => $item->status,
                        'status_label' => $statusLabels[$item->status] ?? ucfirst($item->status),
                        'is_today' => $isToday,
                        'can_checkin' => in_array($item->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED], true),
                    ];
                });

                return response()->json([
                    'success' => true,
                    'multiple_matches' => true,
                    'message' => "Ditemukan {$candidates->count()} reservasi untuk \"{$input}\". Silakan pilih jadwal yang sesuai:",
                    'matches' => $matchesList,
                ]);
            }
        }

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
            'customer_name' => $booking->customer_name ?: ($booking->user?->name ?? 'Tamu'),
            'customer_phone' => $booking->customer_phone ?: ($booking->user?->phone ?? '-'),
            'customer_email' => $booking->customer_email ?: ($booking->user?->email ?? '-'),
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

        $needed = [
            Booking::STATUS_CHECKED => 'booking-checkin',
            Booking::STATUS_COMPLETED => 'booking-edit',
            Booking::STATUS_CANCELLED => 'booking-cancel',
            Booking::STATUS_CONFIRMED => 'payment-verify',
        ][$newStatus];
        abort_unless($request->user()->hasPermission($needed), 403, "Anda tidak memiliki izin [{$needed}].");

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
                if (! $this->bookingService->cancel($booking)) {
                    $errorMsg = "Reservasi {$booking->code} tidak dapat dibatalkan karena sudah dibayar atau telah selesai.";
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => $errorMsg,
                        ], 422);
                    }

                    return back()->with('error', $errorMsg);
                }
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

        $needed = ['checkin' => 'booking-checkin', 'complete' => 'booking-edit', 'cancel' => 'booking-cancel'][$validated['action']];
        abort_unless($request->user()->hasPermission($needed), 403, "Anda tidak memiliki izin [{$needed}].");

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
                $cancelledCount = 0;
                $skippedCount = 0;
                foreach ($bookings as $b) {
                    if ($this->bookingService->cancel($b)) {
                        $cancelledCount++;
                    } else {
                        $skippedCount++;
                    }
                }

                if ($skippedCount > 0 && $cancelledCount === 0) {
                    return back()->with('error', 'Reservasi terpilih tidak dapat dibatalkan karena sudah dibayar atau telah selesai.');
                }

                if ($skippedCount > 0) {
                    return back()->with('success', "{$cancelledCount} reservasi berhasil dibatalkan. {$skippedCount} reservasi dilewati karena sudah dibayar.");
                }

                return back()->with('success', "{$count} reservasi berhasil dibatalkan.");
        }

        return back();
    }
}
