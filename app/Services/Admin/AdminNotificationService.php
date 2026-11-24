<?php

namespace App\Services\Admin;

use App\Models\ActivityLog;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class AdminNotificationService
{
    /**
     * Ambil seluruh notifikasi aktif untuk admin.
     *
     * @return array{unread_count: int, items: Collection<int, array<string, mixed>>}
     */
    public function getNotifications(): array
    {
        $items = collect();
        $unreadCount = 0;

        if (Schema::hasTable('bookings')) {
            // 1. Pesanan menunggu verifikasi bayar (status pending)
            $pendingBookings = Booking::with('court.venue')
                ->where('status', Booking::STATUS_PENDING)
                ->latest('id')
                ->limit(5)
                ->get();

            $unreadCount += $pendingBookings->count();

            foreach ($pendingBookings as $b) {
                $venueName = $b->court?->venue?->name ?? 'Venue';
                $items->push([
                    'type' => 'pending_payment',
                    'title' => 'Menunggu Pembayaran',
                    'subtitle' => "{$b->code} · {$b->customer_name}",
                    'detail' => 'Rp '.number_format($b->total_amount, 0, ',', '.')." di {$venueName}",
                    'time' => Carbon::parse($b->created_at)->diffForHumans(),
                    'created_at' => $b->created_at,
                    'url' => route('admin.bookings.index', ['search' => $b->code]),
                    'icon' => 'credit-card',
                    'tone' => 'warning',
                    'unread' => true,
                ]);
            }

            // 2. Pesanan terkonfirmasi baru (dalam 24 jam terakhir)
            $confirmedBookings = Booking::with('court.venue')
                ->where('status', Booking::STATUS_CONFIRMED)
                ->where('created_at', '>=', now()->subHours(24))
                ->latest('id')
                ->limit(5)
                ->get();

            foreach ($confirmedBookings as $b) {
                $venueName = $b->court?->venue?->name ?? 'Venue';
                $items->push([
                    'type' => 'booking_confirmed',
                    'title' => 'Reservasi Terkonfirmasi',
                    'subtitle' => "{$b->code} · {$b->customer_name}",
                    'detail' => "{$venueName} ({$b->booking_date})",
                    'time' => Carbon::parse($b->updated_at ?? $b->created_at)->diffForHumans(),
                    'created_at' => $b->updated_at ?? $b->created_at,
                    'url' => route('admin.bookings.index', ['search' => $b->code]),
                    'icon' => 'calendar-check',
                    'tone' => 'brand',
                    'unread' => false,
                ]);
            }
        }

        // 3. Aktivitas penting / log terbaru
        if (Schema::hasTable('activity_logs')) {
            $logs = ActivityLog::latest('id')->limit(4)->get();
            foreach ($logs as $l) {
                // Hindari duplikasi jika sudah ada item booking dengan kode yang sama
                $alreadyExists = $items->contains(fn ($it) => str_contains((string) $l->target, (string) ($it['subtitle'] ?? '___NOMATCH___')));
                if (! $alreadyExists) {
                    $items->push([
                        'type' => 'activity',
                        'title' => ucfirst($l->action),
                        'subtitle' => $l->actor_name,
                        'detail' => $l->target,
                        'time' => Carbon::parse($l->created_at)->diffForHumans(),
                        'created_at' => $l->created_at,
                        'url' => route('admin.activity-logs.index'),
                        'icon' => $l->icon ?? 'bell',
                        'tone' => $l->tone ?? 'neutral',
                        'unread' => false,
                    ]);
                }
            }
        }

        $sortedItems = $items->sortByDesc('created_at')->values()->take(8);

        return [
            'unread_count' => $unreadCount,
            'items' => $sortedItems,
        ];
    }
}
