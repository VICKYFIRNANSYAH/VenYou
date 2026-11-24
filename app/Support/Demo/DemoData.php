<?php

namespace App\Support\Demo;

use Illuminate\Support\Carbon;

/**
 * Data CONTOH untuk pratinjau tampilan admin (lihat config/venyou.php → demo_data).
 *
 * Semua nilai deterministik (bukan acak) dan seluruhnya fiktif. Class ini TIDAK dipakai
 * di produksi. Hapus pemanggilannya di service ketika modul asli sudah tersedia.
 */
class DemoData
{
    /**
     * Jalankan generator data contoh HANYA bila VENYOU_DEMO_DATA=true, selain itu kosong.
     * Dipakai controller kerangka agar halaman tetap bisa ditinjau sebelum modulnya jadi.
     *
     * @param  callable(): array<int, mixed>  $generator
     * @return array<int, mixed>
     */
    public static function preview(callable $generator): array
    {
        return config('venyou.demo_data') ? $generator() : [];
    }

    /** @var array<int, array<string, mixed>> */
    private const VENUES = [
        ['name' => 'Arena Futsal Prima', 'sport' => 'Futsal', 'courts' => 4, 'area' => 'Gubeng, Surabaya', 'price' => 180000, 'rating' => 4.8, 'occupancy' => 86, 'status' => 'active', 'image' => 'images/venue-futsal.jpg'],
        ['name' => 'GOR Smash Nusantara', 'sport' => 'Badminton', 'courts' => 8, 'area' => 'Wonokromo, Surabaya', 'price' => 65000, 'rating' => 4.7, 'occupancy' => 78, 'status' => 'active', 'image' => 'images/venue-badminton.jpg'],
        ['name' => 'Hoops Hall Surabaya', 'sport' => 'Basket', 'courts' => 2, 'area' => 'Rungkut, Surabaya', 'price' => 150000, 'rating' => 4.6, 'occupancy' => 64, 'status' => 'active', 'image' => 'images/venue-basket.jpg'],
        ['name' => 'Mini Soccer Park', 'sport' => 'Mini Soccer', 'courts' => 3, 'area' => 'Sukolilo, Surabaya', 'price' => 320000, 'rating' => 4.5, 'occupancy' => 52, 'status' => 'maintenance', 'image' => 'images/venue-minisoccer.jpg'],
    ];

    /** @var array<int, string> */
    private const NAMES = [
        'Aditya Pratama', 'Dewi Maharani', 'Fajar Ramadhan', 'Nabila Putri', 'Rizky Hidayat',
        'Salsabila Ayu', 'Bagas Wicaksono', 'Citra Lestari', 'Hendra Saputra', 'Intan Permata',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function overview(int $days): array
    {
        $days = max(7, min($days, 90));
        $today = Carbon::today();

        $labels = [];
        $revenue = [];
        $bookings = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $weekend = in_array($date->dayOfWeek, [0, 5, 6], true);
            $wave = sin(($days - $i) / 2.6) * 0.18 + cos(($days - $i) / 5.1) * 0.1;
            $growth = 1 + (($days - $i) / $days) * 0.28;
            $base = ($weekend ? 4_300_000 : 2_650_000) * (1 + $wave) * $growth;

            $revenue[] = (int) round($base / 50_000) * 50_000;
            $bookings[] = (int) round(($weekend ? 22 : 13) * (1 + $wave) * $growth);
            $labels[] = $date->translatedFormat('d M');
        }

        $half = intdiv($days, 2);
        $prev = array_sum(array_slice($revenue, 0, $half));
        $curr = array_sum(array_slice($revenue, $half));
        $revDelta = $prev > 0 ? round((($curr - $prev) / $prev) * 100, 1) : 0.0;

        $prevB = array_sum(array_slice($bookings, 0, $half));
        $currB = array_sum(array_slice($bookings, $half));
        $bookDelta = $prevB > 0 ? round((($currB - $prevB) / $prevB) * 100, 1) : 0.0;

        return [
            'kpis' => [
                [
                    'key' => 'revenue', 'label' => 'Pendapatan', 'icon' => 'wallet', 'color' => 'chart-1',
                    'value' => array_sum($revenue), 'format' => 'rupiahCompact',
                    'delta' => $revDelta, 'hint' => "{$days} hari terakhir", 'spark' => array_slice($revenue, -14),
                ],
                [
                    'key' => 'bookings', 'label' => 'Reservasi', 'icon' => 'calendar-check', 'color' => 'chart-2',
                    'value' => array_sum($bookings), 'format' => 'number',
                    'delta' => $bookDelta, 'hint' => "{$days} hari terakhir", 'spark' => array_slice($bookings, -14),
                ],
                [
                    'key' => 'occupancy', 'label' => 'Okupansi Lapangan', 'icon' => 'layers', 'color' => 'chart-4',
                    'value' => 72, 'format' => 'percent',
                    'delta' => 4.1, 'hint' => 'Rata-rata semua venue', 'spark' => [58, 61, 60, 66, 64, 70, 69, 72, 71, 74, 70, 73, 72, 72],
                ],
                [
                    'key' => 'customers', 'label' => 'Customer Baru', 'icon' => 'users', 'color' => 'chart-3',
                    'value' => 148, 'format' => 'number',
                    'delta' => -2.3, 'hint' => "{$days} hari terakhir", 'spark' => [9, 12, 8, 14, 11, 10, 13, 9, 12, 15, 10, 11, 9, 12],
                ],
            ],
            'revenue' => ['labels' => $labels, 'values' => $revenue],
            'statusBreakdown' => [
                ['label' => 'Selesai', 'value' => 312, 'color' => 'status-completed'],
                ['label' => 'Terkonfirmasi', 'value' => 148, 'color' => 'status-confirmed'],
                ['label' => 'Check-in', 'value' => 36, 'color' => 'status-checked'],
                ['label' => 'Batal', 'value' => 41, 'color' => 'status-cancelled'],
                ['label' => 'No-show', 'value' => 18, 'color' => 'status-noshow'],
            ],
            'occupancy' => array_map(fn ($v) => ['name' => $v['name'], 'sport' => $v['sport'], 'value' => $v['occupancy']], self::VENUES),
            'peakHours' => [
                ['hour' => '16', 'value' => 38], ['hour' => '17', 'value' => 54], ['hour' => '18', 'value' => 82],
                ['hour' => '19', 'value' => 100], ['hour' => '20', 'value' => 94], ['hour' => '21', 'value' => 71],
                ['hour' => '22', 'value' => 40], ['hour' => '23', 'value' => 18],
            ],
            'pendingPayments' => self::pendingPayments(),
            'recentBookings' => self::bookings(6),
            'activities' => self::activities(5),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function bookings(int $limit = 10): array
    {
        $rows = [
            ['Aditya Pratama', 'Arena Futsal Prima', 'Lapangan 2', 0, '19:00 – 21:00', 360000, 'confirmed'],
            ['Dewi Maharani', 'GOR Smash Nusantara', 'Court 5', 0, '18:00 – 19:00', 65000, 'checked'],
            ['Fajar Ramadhan', 'Hoops Hall Surabaya', 'Lapangan A', 0, '20:00 – 22:00', 300000, 'confirmed'],
            ['Nabila Putri', 'GOR Smash Nusantara', 'Court 2', -1, '17:00 – 18:00', 65000, 'completed'],
            ['Rizky Hidayat', 'Arena Futsal Prima', 'Lapangan 1', -1, '20:00 – 21:00', 180000, 'completed'],
            ['Salsabila Ayu', 'Mini Soccer Park', 'Lapangan 3', -1, '19:00 – 21:00', 640000, 'noshow'],
            ['Bagas Wicaksono', 'Arena Futsal Prima', 'Lapangan 4', -2, '21:00 – 22:00', 180000, 'completed'],
            ['Citra Lestari', 'GOR Smash Nusantara', 'Court 7', -2, '16:00 – 17:00', 65000, 'cancelled'],
            ['Hendra Saputra', 'Hoops Hall Surabaya', 'Lapangan B', -3, '19:00 – 20:00', 150000, 'completed'],
            ['Intan Permata', 'Arena Futsal Prima', 'Lapangan 3', -3, '18:00 – 19:00', 180000, 'completed'],
        ];

        return collect($rows)->take($limit)->values()->map(fn ($r, $i) => [
            'code' => 'VY-'.date('ym').'-'.str_pad((string) (248 - $i), 4, '0', STR_PAD_LEFT),
            'customer' => $r[0], 'venue' => $r[1], 'court' => $r[2],
            'date' => Carbon::today()->addDays($r[3])->translatedFormat('d M Y'),
            'time' => $r[4], 'total' => $r[5], 'status' => $r[6],
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function pendingPayments(): array
    {
        return [
            ['code' => 'VY-'.date('ym').'-0248', 'customer' => 'Aditya Pratama', 'amount' => 360000, 'method' => 'Transfer BCA', 'ago' => '12 menit lalu'],
            ['code' => 'VY-'.date('ym').'-0247', 'customer' => 'Fajar Ramadhan', 'amount' => 300000, 'method' => 'Transfer Mandiri', 'ago' => '41 menit lalu'],
            ['code' => 'VY-'.date('ym').'-0244', 'customer' => 'Salsabila Ayu', 'amount' => 640000, 'method' => 'Payment Gateway', 'ago' => '2 jam lalu'],
            ['code' => 'VY-'.date('ym').'-0241', 'customer' => 'Hendra Saputra', 'amount' => 150000, 'method' => 'Transfer BRI', 'ago' => '3 jam lalu'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function activities(int $limit = 12): array
    {
        $rows = [
            ['Admin Utama', 'memverifikasi pembayaran', 'VY-'.date('ym').'-0246', 'success', '5 menit lalu', 'check-circle'],
            ['Dewi Maharani', 'melakukan check-in via QR', 'GOR Smash Nusantara · Court 5', 'brand', '18 menit lalu', 'qr'],
            ['Aditya Pratama', 'membuat reservasi baru', 'Arena Futsal Prima · Lapangan 2', 'brand', '35 menit lalu', 'calendar-check'],
            ['Staff Kasir', 'menolak bukti pembayaran', 'VY-'.date('ym').'-0239 (nominal tidak sesuai)', 'danger', '1 jam lalu', 'alert'],
            ['Admin Utama', 'mengubah harga lapangan', 'Hoops Hall Surabaya · Rp 150.000/jam', 'warning', '2 jam lalu', 'wallet'],
            ['Citra Lestari', 'membatalkan reservasi', 'VY-'.date('ym').'-0237', 'neutral', '3 jam lalu', 'x'],
            ['Admin Utama', 'menambahkan venue', 'Mini Soccer Park', 'success', 'Kemarin, 16:20', 'building'],
            ['Staff Kasir', 'masuk ke sistem', 'IP 103.xx.xx.12', 'neutral', 'Kemarin, 08:02', 'user'],
            ['Admin Utama', 'mengubah peran pengguna', 'Staff Kasir → Operator', 'warning', '2 hari lalu', 'shield'],
            ['Nabila Putri', 'mengunggah bukti pembayaran', 'VY-'.date('ym').'-0230', 'brand', '2 hari lalu', 'receipt'],
            ['Admin Utama', 'mengekspor laporan transaksi', 'Periode bulan lalu (CSV)', 'neutral', '3 hari lalu', 'download'],
            ['Rizky Hidayat', 'mendaftar akun', 'rizky.h@example.test', 'success', '3 hari lalu', 'user'],
        ];

        return collect($rows)->take($limit)->map(fn ($r) => [
            'actor' => $r[0], 'action' => $r[1], 'target' => $r[2], 'tone' => $r[3], 'time' => $r[4], 'icon' => $r[5],
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function venues(): array
    {
        return self::VENUES;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function customers(): array
    {
        return collect(self::NAMES)->map(fn ($name, $i) => [
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.test',
            'phone' => '0812-'.str_pad((string) (3100 + $i * 137), 4, '0', STR_PAD_LEFT).'-'.str_pad((string) (7200 + $i * 91), 4, '0', STR_PAD_LEFT),
            'bookings' => [14, 9, 22, 6, 17, 3, 11, 8, 5, 12][$i],
            'spent' => [2_340_000, 1_180_000, 4_020_000, 640_000, 2_860_000, 310_000, 1_950_000, 920_000, 560_000, 1_740_000][$i],
            'joined' => Carbon::today()->subDays(12 + $i * 17)->translatedFormat('d M Y'),
            'status' => $i === 5 ? 'inactive' : 'active',
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function transactions(): array
    {
        $rows = [
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0246', 'Transfer BCA', 'in', 180000, 'verified', 0],
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0245', 'Payment Gateway', 'in', 65000, 'verified', 0],
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0248', 'Transfer BCA', 'in', 360000, 'pending', 0],
            ['Refund pembatalan', 'VY-'.date('ym').'-0237', 'Transfer BRI', 'out', 65000, 'verified', -1],
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0236', 'Payment Gateway', 'in', 300000, 'verified', -1],
            ['Biaya perawatan lapangan', 'EXP-0112', 'Kas operasional', 'out', 450000, 'verified', -2],
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0233', 'Transfer Mandiri', 'in', 640000, 'verified', -2],
            ['Pembayaran reservasi', 'VY-'.date('ym').'-0231', 'Payment Gateway', 'in', 180000, 'rejected', -3],
        ];

        return collect($rows)->map(fn ($r) => [
            'title' => $r[0], 'ref' => $r[1], 'method' => $r[2], 'type' => $r[3], 'amount' => $r[4], 'status' => $r[5],
            'date' => Carbon::today()->addDays($r[6])->translatedFormat('d M Y'),
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function adminUsers(): array
    {
        return [
            ['name' => 'Admin Utama', 'email' => 'admin@venyou.test', 'role' => 'Admin', 'last' => 'Aktif sekarang', 'status' => 'active'],
            ['name' => 'Staff Kasir', 'email' => 'kasir@venyou.test', 'role' => 'Operator', 'last' => '1 jam lalu', 'status' => 'active'],
            ['name' => 'Staff Lapangan', 'email' => 'lapangan@venyou.test', 'role' => 'Operator', 'last' => 'Kemarin', 'status' => 'active'],
            ['name' => 'Auditor Keuangan', 'email' => 'audit@venyou.test', 'role' => 'Viewer', 'last' => '5 hari lalu', 'status' => 'inactive'],
        ];
    }
}
