<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserDashboardService
{
    /**
     * Ambil ringkasan statistik, jadwal terdekat, dan riwayat booking user.
     *
     * @return array{
     *     stats: array<string, int>,
     *     upcomingSchedules: Collection<int, object>,
     *     recentBookings: Collection<int, object>,
     * }
     */
    public function getSummary(?User $user): array
    {
        $userId = $user?->id;

        return [
            'stats' => [
                'totalBookings' => $this->countBookings($userId),
                'upcomingBookings' => $this->countUpcomingBookings($userId),
                'pendingPayments' => $this->countPendingPayments($userId),
                'completedBookings' => $this->countBookings($userId, ['completed']),
            ],
            'upcomingSchedules' => $this->getUpcomingSchedules($userId),
            'recentBookings' => $this->getRecentBookings($userId),
        ];
    }

    /**
     * @param  list<string>|null  $statuses
     */
    private function countBookings(?int $userId, ?array $statuses = null): int
    {
        if (! $this->hasUserBookingsTable() || ! $userId) {
            return 0;
        }

        $query = DB::table('bookings')->where('user_id', $userId);

        if ($statuses !== null && Schema::hasColumn('bookings', 'status')) {
            $query->whereIn('status', $statuses);
        }

        return $query->count();
    }

    private function countUpcomingBookings(?int $userId): int
    {
        if (! $this->hasUserBookingsTable() || ! $userId || ! Schema::hasColumn('bookings', 'booking_date')) {
            return 0;
        }

        $query = DB::table('bookings')
            ->where('user_id', $userId)
            ->whereDate('booking_date', '>=', now()->toDateString());

        if (Schema::hasColumn('bookings', 'status')) {
            $query->whereIn('status', ['pending', 'confirmed', 'checked']);
        }

        return $query->count();
    }

    private function countPendingPayments(?int $userId): int
    {
        if (! $this->hasUserBookingsTable() || ! $userId || ! Schema::hasTable('payments')) {
            return 0;
        }

        return DB::table('payments')
            ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->where('bookings.user_id', $userId)
            ->whereIn('payments.status', ['unpaid', 'pending', 'waiting_verification'])
            ->count();
    }

    /**
     * @return Collection<int, object>
     */
    private function getUpcomingSchedules(?int $userId): Collection
    {
        if (! $this->hasUserBookingsTable() || ! $userId || ! Schema::hasColumn('bookings', 'booking_date')) {
            return collect();
        }

        $query = DB::table('bookings')
            ->where('user_id', $userId)
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->orderBy('booking_date');

        if (Schema::hasColumn('bookings', 'start_time')) {
            $query->orderBy('start_time');
        }

        if (Schema::hasColumn('bookings', 'status')) {
            $query->whereIn('status', ['pending', 'confirmed', 'checked']);
        }

        return $query->limit(3)->get();
    }

    /**
     * @return Collection<int, object>
     */
    private function getRecentBookings(?int $userId): Collection
    {
        if (! $this->hasUserBookingsTable() || ! $userId) {
            return collect();
        }

        return DB::table('bookings')
            ->where('user_id', $userId)
            ->latest('id')
            ->limit(5)
            ->get();
    }

    private function hasUserBookingsTable(): bool
    {
        return Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'user_id');
    }
}
