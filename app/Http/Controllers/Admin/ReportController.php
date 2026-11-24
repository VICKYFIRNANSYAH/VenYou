<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $venues = Venue::orderBy('name')->get(['id', 'name']);

        $query = Booking::with('court.venue')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED])
            ->latest('booking_date');

        $periode = $request->input('periode', 'this_month');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $venueId = $request->input('venue_id');

        // Filter Periode Waktu
        if ($periode === 'this_month') {
            $query->whereBetween('booking_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        } elseif ($periode === 'last_month') {
            $query->whereBetween('booking_date', [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()]);
        } elseif ($periode === 'last_3_months') {
            $query->whereBetween('booking_date', [now()->subMonths(3)->startOfDay()->toDateString(), now()->endOfDay()->toDateString()]);
        } elseif ($periode === 'custom' && $startDate && $endDate) {
            $query->whereBetween('booking_date', [$startDate, $endDate]);
        }

        // Filter Venue
        if ($venueId && $venueId !== 'all') {
            $query->whereHas('court', function ($q) use ($venueId) {
                $q->where('venue_id', $venueId);
            });
        }

        // Hitung ringkasan
        $allMatching = (clone $query)->get();
        $totalRevenue = (int) $allMatching->sum('total_amount');
        $totalHours = (int) $allMatching->sum('duration_hours');
        $totalTransactions = $allMatching->count();
        $avgTicket = $totalTransactions > 0 ? (int) ($totalRevenue / $totalTransactions) : 0;

        $paginator = $query->paginate(15)->withQueryString();

        return view('admin.reports.index', [
            'paginator' => $paginator,
            'venues' => $venues,
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_hours' => $totalHours,
                'total_transactions' => $totalTransactions,
                'avg_ticket' => $avgTicket,
            ],
            'filters' => [
                'periode' => $periode,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'venue_id' => $venueId,
            ],
        ]);
    }

    /**
     * Unduh laporan dalam format CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Booking::with('court.venue')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED])
            ->latest('booking_date');

        $periode = $request->input('periode', 'this_month');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $venueId = $request->input('venue_id');

        if ($periode === 'this_month') {
            $query->whereBetween('booking_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        } elseif ($periode === 'last_month') {
            $query->whereBetween('booking_date', [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()]);
        } elseif ($periode === 'last_3_months') {
            $query->whereBetween('booking_date', [now()->subMonths(3)->startOfDay()->toDateString(), now()->endOfDay()->toDateString()]);
        } elseif ($periode === 'custom' && $startDate && $endDate) {
            $query->whereBetween('booking_date', [$startDate, $endDate]);
        }

        if ($venueId && $venueId !== 'all') {
            $query->whereHas('court', function ($q) use ($venueId) {
                $q->where('venue_id', $venueId);
            });
        }

        $filename = 'laporan-transaksi-venyou-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Menulis BOM untuk kompatibilitas Microsoft Excel membaca UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom
            fputcsv($handle, [
                'No',
                'Kode Booking',
                'Nama Customer',
                'Kontak',
                'Email',
                'Venue',
                'Lapangan',
                'Tanggal Main',
                'Waktu Main',
                'Durasi (Jam)',
                'Total Nominal (IDR)',
                'Status Tiket',
                'Waktu Pembayaran',
            ]);

            $no = 1;
            $query->chunk(100, function ($bookings) use ($handle, &$no) {
                foreach ($bookings as $b) {
                    fputcsv($handle, [
                        $no++,
                        $b->code,
                        $b->customer_name,
                        $b->customer_phone,
                        $b->customer_email,
                        $b->court?->venue?->name ?? '-',
                        $b->court?->name ?? '-',
                        $b->booking_date,
                        sprintf('%02d:00 - %02d:00', $b->startHour(), $b->endHour()),
                        $b->duration_hours,
                        $b->total_amount,
                        $b->status,
                        $b->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
