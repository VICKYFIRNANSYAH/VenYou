<?php

namespace App\Models;

use App\Services\ImageCompressionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VenuePhoto extends Model
{
    /** Batas foto galeri per venue (di luar foto cover). */
    public const MAX_PER_VENUE = 12;

    protected $fillable = ['venue_id', 'path', 'caption', 'sort'];

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /** Foto hasil upload admin disimpan di disk publik ('venues/gallery/…'); selain itu aset bawaan di folder public. */
    public function isUploaded(): bool
    {
        return str_starts_with($this->path, 'venues/');
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http')) {
            return $this->path;
        }

        return $this->isUploaded() ? asset('storage/'.$this->path) : asset($this->path);
    }

    public function getThumbUrlAttribute(): string
    {
        if ($this->isUploaded()) {
            $thumb = app(ImageCompressionService::class)->thumbPath($this->path);

            if (Storage::disk('public')->exists($thumb)) {
                return asset('storage/'.$thumb);
            }
        }

        return $this->url;
    }
}
