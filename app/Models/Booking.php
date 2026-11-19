<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CHECKED = 'checked';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_NOSHOW = 'noshow';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'code', 'user_id', 'court_id', 'customer_name', 'customer_phone', 'customer_email',
        'booking_date', 'start_time', 'end_time', 'duration_hours', 'total_amount',
        'status', 'expires_at', 'cancelled_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'expires_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Booking yang sedang memakai slot: sudah dikonfirmasi, atau menunggu bayar dan belum kedaluwarsa. */
    public function scopeBlocking(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereIn('status', [self::STATUS_CONFIRMED, self::STATUS_CHECKED, self::STATUS_COMPLETED])
                ->orWhere(function (Builder $q) {
                    $q->where('status', self::STATUS_PENDING)->where('expires_at', '>', now());
                });
        });
    }

    public function startHour(): int
    {
        return (int) substr((string) $this->start_time, 0, 2);
    }

    public function endHour(): int
    {
        return $this->startHour() + (int) $this->duration_hours;
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_PENDING && $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true) && ! $this->isExpired();
    }

    /** Status untuk tampilan: pesanan pending yang lewat batas bayar tampil sebagai dibatalkan. */
    public function displayStatus(): string
    {
        return $this->isExpired() ? self::STATUS_CANCELLED : $this->status;
    }
}
