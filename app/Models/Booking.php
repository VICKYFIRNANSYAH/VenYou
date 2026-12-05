<?php

namespace App\Models;

use App\Observers\BookingObserver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy(BookingObserver::class)]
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
        'status', 'expires_at', 'cancelled_at', 'invoice_sent_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'expires_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'invoice_sent_at' => 'datetime',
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

    public function review(): HasOne
    {
        return $this->hasOne(VenueReview::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function paymentMethodLabel(): string
    {
        $payment = $this->relationLoaded('latestPayment')
            ? $this->latestPayment
            : ($this->relationLoaded('payments') ? $this->payments->sortByDesc('id')->first() : $this->latestPayment);

        return $payment?->channelLabel() ?? 'Payment Gateway';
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

    public function isPastEndTime(): bool
    {
        $endDateTime = Carbon::parse($this->booking_date->toDateString().' '.$this->end_time);

        return now()->greaterThanOrEqualTo($endDateTime);
    }

    public function canBeCancelled(): bool
    {
        return $this->status === self::STATUS_PENDING && ! $this->isExpired();
    }

    public function isPaid(): bool
    {
        return in_array($this->status, [self::STATUS_CONFIRMED, self::STATUS_CHECKED, self::STATUS_COMPLETED], true);
    }

    /** Sinkronisasi reservasi checked yang waktu mainnya telah berakhir ke status completed. */
    public static function syncCompleted(): void
    {
        static::where('status', self::STATUS_CHECKED)
            ->where(function (Builder $q) {
                $q->whereDate('booking_date', '<', now()->toDateString())
                    ->orWhere(function (Builder $sub) {
                        $sub->whereDate('booking_date', now()->toDateString())
                            ->whereTime('end_time', '<=', now()->toTimeString());
                    });
            })
            ->update(['status' => self::STATUS_COMPLETED]);
    }

    /** Status untuk tampilan: pesanan pending yang lewat batas bayar tampil sebagai dibatalkan, dan checked yang waktu mainnya selesai tampil sebagai selesai. */
    public function displayStatus(): string
    {
        if ($this->isExpired()) {
            return self::STATUS_CANCELLED;
        }

        if ($this->status === self::STATUS_CHECKED && $this->isPastEndTime()) {
            return self::STATUS_COMPLETED;
        }

        return $this->status;
    }

    public function getDisplayStatusAttribute(): string
    {
        return $this->displayStatus();
    }

    public function getTotalPriceAttribute(): int
    {
        return (int) $this->total_amount;
    }
}
