<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenueReview extends Model
{
    protected $fillable = ['venue_id', 'user_id', 'booking_id', 'reviewer_name', 'rating', 'comment', 'is_visible'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Ulasan yang tampil publik dan dihitung ke rating venue. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /** Ulasan dari pemain yang benar-benar sudah bermain (terikat ke booking). */
    public function isVerified(): bool
    {
        return $this->booking_id !== null;
    }
}
