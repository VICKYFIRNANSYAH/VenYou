<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'court_id', 'user_id', 'customer_name', 'customer_phone',
        'booking_date', 'start_time', 'end_time', 'total_amount', 'status',
        'qr_token', 'checked_in_at', 'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_amount' => 'decimal:2',
        'checked_in_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $booking) {
            $booking->code ??= 'BY-'.strtoupper(Str::random(8));
            $booking->qr_token ??= Str::random(40);
        });
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getIsCheckedInAttribute(): bool
    {
        return ! is_null($this->checked_in_at);
    }
}
