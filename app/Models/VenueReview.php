<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VenueReview extends Model
{
    protected $fillable = ['venue_id', 'user_id', 'reviewer_name', 'rating', 'comment'];

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }
}
