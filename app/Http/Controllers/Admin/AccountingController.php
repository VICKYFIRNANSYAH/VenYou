<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Export\SimpleXlsxExporter;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccountingController extends Controller
{
    public function index(): View
    {
        $confirmedQuery = Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED]);
        $pendingQuery = Booking::where('status', Booking::STATUS_PENDING);

        if (Booking::exists()) {
            $in = (int) $confirmedQuery->sum('total_amount');
            $out = 0;
            $pending = (int) $pendingQuery->sum('total_amount');

            $recent = Booking::with(['court.venue', 'latestPayment'])
                ->latest('id')
                ->limit(15)
                ->get();

            $rows = $recent->map(function (Booking $b) {
                $isPaid = in_array($b->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED], true);

                return [
                    'title' => 'Pembayaran reservasi '.($b->court?->venue?->name ?? 'Venue'),
                    'label' => 'Pembayaran reservasi '.($b->court?->venue?->name ?? 'Venue'),
                    'ref' => $b->code,
                    'method' => $b->paymentMethodLabel(),
                    'type' => 'in',
                    'amount' => $b->total_amount,
                    'status' => $isPaid ? 'verified' : ($b->status === Booking::STATUS_PENDING ? 'pending' : 'cancelled'),
                    'date' => Carbon::parse($b->created_at)->translatedFormat('d M Y, H:i'),
                ];
            })->all();
        } else {
            $demoRows = DemoData::preview(fn () => DemoData::transactions());
            $rows = $demoRows;
            $in = collect($demoRows)->where('type', 'in')->where('status', 'verified')->sum('amount');
            $out = collect($demoRows)->where('type', 'out')->sum('amount');
            $pending = collect($demoRows)->where('status', 'pending')->sum('amount');
        }

        return view('admin.accounting.index', [
            'rows' => $rows,
            'in' => $in,
            'out' => $out,
            'pending' => $pending,
        ]);
    }

    /**
     * Unduh rekapitulasi transaksi accounting dalam format XLSX.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $rows = [];
        $no = 1;
        $totalNominal = 0;

        if (Booking::exists()) {
            $bookings = Booking::with(['court.venue', 'latestPayment'])
                ->latest('id')
                ->get();

            foreach ($bookings as $b) {
                $isPaid = in_array($b->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED], true);
                $statusLabel = $isPaid ? 'Terverifikasi' : ($b->status === Booking::STATUS_PENDING ? 'Menunggu' : 'Dibatalkan');
                $amount = (int) $b->total_amount;
                if ($isPaid) {
                    $totalNominal += $amount;
                }

                $rows[] = [
                    $no++,
                    $b->code,
                    'Pembayaran reservasi '.($b->court?->venue?->name ?? 'Venue'),
                    $b->paymentMethodLabel(),
                    'Masuk',
                    $amount,
                    $statusLabel,
                    $b->created_at ? $b->created_at->format('Y-m-d H:i') : '-',
                ];
            }
        } else {
            $demoRows = DemoData::preview(fn () => DemoData::transactions());
            foreach ($demoRows as $t) {
                $amount = (int) ($t['amount'] ?? 0);
                if (($t['status'] ?? '') === 'verified') {
                    $totalNominal += $amount;
                }
                $rows[] = [
                    $no++,
                    $t['ref'] ?? '-',
                    $t['title'] ?? 'Transaksi',
                    $t['method'] ?? 'QRIS',
                    ($t['type'] ?? 'in') === 'in' ? 'Masuk' : 'Keluar',
                    $amount,
                    ($t['status'] ?? '') === 'verified' ? 'Terverifikasi' : 'Menunggu',
                    $t['date'] ?? '-',
                ];
            }
        }

        $headers = [
            'No',
            'Referensi / Kode',
            'Keterangan Transaksi',
            'Metode Pembayaran',
            'Arus Kas',
            'Nominal (IDR)',
            'Status',
            'Waktu Transaksi',
        ];

        $columnWidths = [
            0 => 6,   // No
            1 => 20,  // Kode
            2 => 36,  // Keterangan
            3 => 22,  // Metode
            4 => 14,  // Arus Kas
            5 => 22,  // Nominal
            6 => 16,  // Status
            7 => 22,  // Waktu
        ];

        $summary = ['TOTAL TERVERIFIKASI', '', '', '', '', $totalNominal, '', ''];

        return SimpleXlsxExporter::download(
            filename: 'rekap-accounting-venyou-'.now()->format('Ymd-His').'.xlsx',
            sheetTitle: 'Rekap Accounting',
            headers: $headers,
            rows: $rows,
            columnWidths: $columnWidths,
            summary: $summary,
            title: 'VENYOU · REKAPITULASI ARUS KAS & TRANSAKSI',
            subtitle: 'Dicetak pada '.now()->translatedFormat('d F Y H:i').' WIB'
        );
    }
}
