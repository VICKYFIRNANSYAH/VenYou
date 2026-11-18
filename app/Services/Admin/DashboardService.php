<?php

namespace App\Services\Admin;

use App\Support\Demo\DemoData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyiapkan seluruh data halaman Overview admin.
 *
 * Prinsip: aman dipanggil kapan pun, bahkan saat tabel belum dibuat anggota tim lain
 * (setiap query dijaga Schema::hasTable / hasColumn). Jika tabel belum ada dan
 * config('venyou.demo_data') aktif, data contoh dari DemoData dipakai sebagai pratinjau.
 */
class DashboardService
{
    public const RANGES = [7, 30, 90];

    /**
     * @return array<string, mixed>
     */
    public function getOverview(int $range = 30): array
    {
        $range = in_array($range, self::RANGES, true) ? $range : 30;
        $demo = (bool) config('venyou.demo_data') && ! Schema::hasTable('bookings');

        if ($demo) {
            return ['demo' => true, 'range' => $range] + DemoData::overview($range);
        }

        return [
            'demo' => false,
            'range' => $range,
            'kpis' => $this->kpis($range),
            'revenue' => $this->revenueSeries($range),
            'statusBreakdown' => $this->statusBreakdown(),
            'occupancy' => [],
            'peakHours' => [],
            'pendingPayments' => [],
            'recentBookings' => $this->recentBookings(),
            'activities' => [],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function kpis(int $range): array
    {
        $series = $this->revenueSeries($range);

        return [
            [
                'key' => 'revenue', 'label' => 'Pendapatan', 'icon' => 'wallet', 'color' => 'chart-1',
                'value' => array_sum($series['values']), 'format' => 'rupiahCompact',
                'delta' => null, 'hint' => "{$range} hari terakhir", 'spark' => [],
            ],
            [
                'key' => 'bookings', 'label' => 'Reservasi Hari Ini', 'icon' => 'calendar-check', 'color' => 'chart-2',
                'value' => $this->countTodayBookings(), 'format' => 'number',
                'delta' => null, 'hint' => 'Jadwal main '.now()->format('d M Y'), 'spark' => [],
            ],
            [
                'key' => 'venues', 'label' => 'Venue Aktif', 'icon' => 'building', 'color' => 'chart-4',
                'value' => $this->safeCount('venues'), 'format' => 'number',
                'delta' => null, 'hint' => 'Terdaftar di sistem', 'spark' => [],
            ],
            [
                'key' => 'customers', 'label' => 'Total Pengguna', 'icon' => 'users', 'color' => 'chart-3',
                'value' => $this->safeCount('users'), 'format' => 'number',
                'delta' => null, 'hint' => 'Akun terdaftar', 'spark' => [],
            ],
        ];
    }

    private function safeCount(string $table): int
    {
        return Schema::hasTable($table) ? DB::table($table)->count() : 0;
    }

    private function countTodayBookings(): int
    {
        if (! Schema::hasTable('bookings') || ! Schema::hasColumn('bookings', 'booking_date')) {
            return 0;
        }

        return DB::table('bookings')->whereDate('booking_date', now()->toDateString())->count();
    }

    /**
     * Pendapatan harian dari tabel bookings (kolom booking_date & total_amount).
     *
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    private function revenueSeries(int $range): array
    {
        $labels = [];
        $values = [];
        $totals = [];

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'booking_date') && Schema::hasColumn('bookings', 'total_amount')) {
            $totals = DB::table('bookings')
                ->selectRaw('DATE(booking_date) as day, SUM(total_amount) as total')
                ->whereDate('booking_date', '>=', now()->subDays($range - 1)->toDateString())
                ->groupBy('day')
                ->pluck('total', 'day')
                ->all();
        }

        for ($i = $range - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');
            $values[] = (int) ($totals[$date->toDateString()] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function statusBreakdown(): array
    {
        if (! Schema::hasTable('bookings') || ! Schema::hasColumn('bookings', 'status')) {
            return [];
        }

        $map = [
            'completed' => ['Selesai', 'status-completed'],
            'confirmed' => ['Terkonfirmasi', 'status-confirmed'],
            'checked_in' => ['Check-in', 'status-checked'],
            'cancelled' => ['Batal', 'status-cancelled'],
            'no_show' => ['No-show', 'status-noshow'],
        ];

        $rows = DB::table('bookings')->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $result = [];
        foreach ($map as $key => [$label, $color]) {
            if (($rows[$key] ?? 0) > 0) {
                $result[] = ['label' => $label, 'value' => (int) $rows[$key], 'color' => $color];
            }
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function recentBookings(): array
    {
        if (! Schema::hasTable('bookings')) {
            return [];
        }

        return DB::table('bookings')->latest('id')->limit(6)->get()->map(fn ($b) => [
            'code' => $b->code ?? '#'.$b->id,
            'customer' => $b->customer_name ?? '-',
            'venue' => $b->venue_name ?? '-',
            'court' => $b->court_name ?? '',
            'date' => $b->booking_date ?? '-',
            'time' => '',
            'total' => (float) ($b->total_amount ?? 0),
            'status' => $b->status ?? 'confirmed',
        ])->all();
    }
}
