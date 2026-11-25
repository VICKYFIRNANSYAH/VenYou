<?php

namespace App\Services\Admin;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Venue;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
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
        // Data contoh hanya untuk pratinjau lokal dan hanya selama belum ada booking sama sekali.
        $demo = (bool) config('venyou.demo_data')
            && (! Schema::hasTable('bookings') || ! DB::table('bookings')->exists());

        if ($demo) {
            return ['demo' => true, 'range' => $range] + DemoData::overview($range);
        }

        return [
            'demo' => false,
            'range' => $range,
            'kpis' => $this->kpis($range),
            'revenue' => $this->revenueSeries($range),
            'statusBreakdown' => $this->statusBreakdown(),
            'occupancy' => $this->occupancy($range),
            'peakHours' => $this->peakHours(),
            'pendingPayments' => $this->pendingPayments(),
            'recentBookings' => $this->recentBookings(),
            'activities' => $this->recentActivities(),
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
                'route' => 'admin.accounting.index',
            ],
            [
                'key' => 'bookings', 'label' => 'Reservasi Hari Ini', 'icon' => 'calendar-check', 'color' => 'chart-2',
                'value' => $this->countTodayBookings(), 'format' => 'number',
                'delta' => null, 'hint' => 'Jadwal main '.now()->format('d M Y'), 'spark' => [],
                'route' => 'admin.bookings.index',
            ],
            [
                'key' => 'venues', 'label' => 'Venue Aktif', 'icon' => 'building', 'color' => 'chart-4',
                'value' => $this->safeCount('venues'), 'format' => 'number',
                'delta' => null, 'hint' => 'Terdaftar di sistem', 'spark' => [],
                'route' => 'admin.venues.index',
            ],
            [
                'key' => 'customers', 'label' => 'Total Customer', 'icon' => 'users', 'color' => 'chart-3',
                'value' => $this->countCustomers(), 'format' => 'number',
                'delta' => null, 'hint' => 'Customer terdaftar', 'spark' => [],
                'route' => 'admin.customers.index',
            ],
        ];
    }

    private function countCustomers(): int
    {
        if (! Schema::hasTable('users')) {
            return 0;
        }

        return DB::table('users')->where('role', 'customer')->count();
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

        return DB::table('bookings')
            ->whereDate('booking_date', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->count();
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
                ->whereIn('status', ['confirmed', 'checked', 'completed'])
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
            'checked' => ['Check-in', 'status-checked'],
            'pending' => ['Menunggu Bayar', 'warning'],
            'cancelled' => ['Batal', 'status-cancelled'],
            'noshow' => ['No-show', 'status-noshow'],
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

        $query = DB::table('bookings')->select('bookings.*')->latest('bookings.id')->limit(6);

        if (Schema::hasTable('courts') && Schema::hasTable('venues')) {
            $query->leftJoin('courts', 'bookings.court_id', '=', 'courts.id')
                ->leftJoin('venues', 'courts.venue_id', '=', 'venues.id')
                ->addSelect('courts.name as court_name', 'venues.name as venue_name');
        }

        return $query->get()->map(fn ($b) => [
            'code' => $b->code ?? '#'.$b->id,
            'customer' => $b->customer_name ?? '-',
            'venue' => $b->venue_name ?? '-',
            'court' => $b->court_name ?? '',
            'date' => $b->booking_date ?? '-',
            'time' => isset($b->start_time) ? substr($b->start_time, 0, 5).' – '.substr((string) $b->end_time, 0, 5) : '',
            'total' => (float) ($b->total_amount ?? 0),
            'status' => $b->status ?? 'pending',
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function pendingPayments(): array
    {
        if (! Schema::hasTable('bookings')) {
            return [];
        }

        return Booking::with('latestPayment')
            ->where('status', 'pending')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn ($b) => [
                'code' => $b->code,
                'customer' => $b->customer_name,
                'amount' => (int) $b->total_amount,
                'method' => $b->paymentMethodLabel(),
                'ago' => Carbon::parse($b->created_at)->diffForHumans(),
            ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function recentActivities(): array
    {
        if (! Schema::hasTable('activity_logs')) {
            return [];
        }

        return ActivityLog::latest('id')
            ->limit(6)
            ->get()
            ->map(fn ($a) => [
                'actor' => $a->actor_name,
                'action' => $a->action,
                'target' => $a->target,
                'tone' => $a->tone,
                'time' => Carbon::parse($a->created_at)->diffForHumans(),
                'icon' => $a->icon,
            ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function peakHours(): array
    {
        if (! Schema::hasTable('bookings')) {
            return [];
        }

        // strftime() hanya ada di SQLite; MySQL pakai HOUR(). Jaga agar query
        // tetap jalan di lokal (sqlite) maupun produksi (mysql).
        $hourExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%H', start_time)"
            : "LPAD(HOUR(start_time), 2, '0')";

        $rows = DB::table('bookings')
            ->whereIn('status', ['confirmed', 'checked', 'completed'])
            ->selectRaw("{$hourExpr} as hour, COUNT(*) as total")
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $hours = ['16', '17', '18', '19', '20', '21', '22', '23'];
        $max = $rows->max() ?: 1;

        return array_map(fn ($h) => [
            'hour' => $h,
            'value' => (int) round((($rows[$h] ?? 0) / $max) * 100),
        ], $hours);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function occupancy(int $range = 30): array
    {
        if (! Schema::hasTable('venues')) {
            return [];
        }

        $venues = Venue::where('is_active', true)->with(['courts' => fn ($q) => $q->where('is_active', true)])->limit(5)->get();

        if ($venues->isEmpty()) {
            return [];
        }

        return $venues->map(function ($v) use ($range) {
            $courtsCount = $v->courts->count();
            $dailyHours = max(1, ($v->close_hour ?? 23) - ($v->open_hour ?? 7));
            $capacity = $courtsCount * $dailyHours * $range;

            $booked = 0;
            if ($courtsCount > 0 && Schema::hasTable('bookings')) {
                $courtIds = $v->courts->pluck('id');
                $booked = (int) DB::table('bookings')
                    ->whereIn('court_id', $courtIds)
                    ->whereIn('status', ['confirmed', 'checked', 'completed'])
                    ->whereDate('booking_date', '>=', now()->subDays($range - 1)->toDateString())
                    ->count();
            }

            $percentage = $capacity > 0 ? (int) min(100, round(($booked / $capacity) * 100)) : 0;

            return [
                'name' => $v->name,
                'sport' => $v->sport_label ?? ucfirst($v->sport),
                'value' => $percentage,
            ];
        })->all();
    }
}
