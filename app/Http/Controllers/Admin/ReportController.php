<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Venue;
use App\Services\Export\SimpleXlsxExporter;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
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
     * Unduh laporan transaksi dalam format XLSX atau CSV.
     */
    public function export(Request $request): BinaryFileResponse|StreamedResponse
    {
        if ($request->input('format') === 'xlsx') {
            return $this->exportXlsx($request);
        }

        return $this->exportCsv($request);
    }

    /**
     * Unduh laporan dalam format Microsoft Excel (.xlsx) dengan tabel dan gaya rapi.
     */
    public function exportXlsx(Request $request): BinaryFileResponse
    {
        $query = $this->buildReportQuery($request);
        $bookings = $query->get();

        $rows = [];
        $no = 1;
        $totalHours = 0;
        $totalRevenue = 0;

        foreach ($bookings as $b) {
            $duration = (int) $b->duration_hours;
            $amount = (int) $b->total_amount;
            $totalHours += $duration;
            $totalRevenue += $amount;

            $statusLabel = match ($b->displayStatus()) {
                Booking::STATUS_COMPLETED => 'Selesai',
                Booking::STATUS_CHECKED => 'Checked-in',
                Booking::STATUS_CONFIRMED => 'Terkonfirmasi',
                Booking::STATUS_PENDING => 'Menunggu Pembayaran',
                default => 'Dibatalkan',
            };

            $rows[] = [
                $no++,
                $b->code,
                $b->customer_name,
                $b->customer_phone ?: '-',
                $b->customer_email ?: '-',
                $b->court?->venue?->name ?? '-',
                $b->court?->name ?? '-',
                $b->booking_date ? $b->booking_date->format('Y-m-d') : '-',
                sprintf('%02d:00 - %02d:00 WIB', $b->startHour(), $b->endHour()),
                $duration,
                $amount,
                $statusLabel,
                $b->created_at ? $b->created_at->format('Y-m-d H:i') : '-',
            ];
        }

        $headers = [
            'No',
            'Kode Booking',
            'Nama Customer',
            'No. Telepon',
            'Email',
            'Venue',
            'Lapangan',
            'Tanggal Main',
            'Waktu Main',
            'Durasi (Jam)',
            'Total Nominal (IDR)',
            'Status Tiket',
            'Waktu Pembayaran',
        ];

        $columnWidths = [
            0 => 6,   // No
            1 => 20,  // Kode Booking
            2 => 26,  // Nama Customer
            3 => 20,  // No. Telepon
            4 => 28,  // Email
            5 => 24,  // Venue
            6 => 20,  // Lapangan
            7 => 16,  // Tanggal Main
            8 => 20,  // Waktu Main
            9 => 14,  // Durasi (Jam)
            10 => 22, // Total Nominal (IDR)
            11 => 18, // Status Tiket
            12 => 22, // Waktu Pembayaran
        ];

        $summary = ['TOTAL', '', '', '', '', '', '', '', '', $totalHours, $totalRevenue, '', ''];
        $periode = $request->input('periode', 'this_month');
        $periodeLabel = match ($periode) {
            'this_month' => 'Bulan Ini ('.now()->translatedFormat('F Y').')',
            'last_month' => 'Bulan Lalu ('.now()->subMonth()->translatedFormat('F Y').')',
            'last_3_months' => '3 Bulan Terakhir',
            'custom' => 'Rentang '.($request->input('start_date') ?: '-').' s/d '.($request->input('end_date') ?: '-'),
            default => 'Seluruh Periode',
        };

        $filename = 'laporan-transaksi-venyou-'.now()->format('Ymd-His').'.xlsx';

        return SimpleXlsxExporter::download(
            filename: $filename,
            sheetTitle: 'Laporan Transaksi',
            headers: $headers,
            rows: $rows,
            columnWidths: $columnWidths,
            summary: $summary,
            title: 'VENYOU · LAPORAN TRANSAKSI VENUE',
            subtitle: 'Periode: '.$periodeLabel.' • Dicetak pada '.now()->translatedFormat('d F Y H:i').' WIB'
        );
    }

    /**
     * Unduh laporan dalam format CSV (dengan proteksi nomor teks agar tidak rusak di Excel).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->buildReportQuery($request);
        $filename = 'laporan-transaksi-venyou-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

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
                    $statusLabel = match ($b->displayStatus()) {
                        Booking::STATUS_COMPLETED => 'Selesai',
                        Booking::STATUS_CHECKED => 'Checked-in',
                        Booking::STATUS_CONFIRMED => 'Terkonfirmasi',
                        Booking::STATUS_PENDING => 'Menunggu Pembayaran',
                        default => 'Dibatalkan',
                    };

                    fputcsv($handle, [
                        $no++,
                        $b->code,
                        self::csvSafe($b->customer_name),
                        "\t".($b->customer_phone ?: '-'), // Prefix tab agar Excel tidak merubah ke 8.12E+10
                        self::csvSafe($b->customer_email ?: '-'),
                        self::csvSafe($b->court?->venue?->name ?? '-'),
                        self::csvSafe($b->court?->name ?? '-'),
                        $b->booking_date ? $b->booking_date->format('Y-m-d') : '-',
                        sprintf('%02d:00 - %02d:00', $b->startHour(), $b->endHour()),
                        $b->duration_hours,
                        $b->total_amount,
                        $statusLabel,
                        $b->created_at ? $b->created_at->format('Y-m-d H:i:s') : '-',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Helper pembangun query laporan transaksi.
     */
    private function buildReportQuery(Request $request)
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

        return $query;
    }

    /** Netralkan sel yang diawali = + - @ agar tidak dieksekusi sebagai rumus oleh Excel/Sheets. */
    private static function csvSafe(?string $value): string
    {
        $value = (string) $value;

        return $value !== '' && $value !== '-' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
