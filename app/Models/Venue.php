<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    public const SPORTS = [
        'futsal' => 'Futsal',
        'badminton' => 'Badminton',
        'basket' => 'Basket',
        'mini-soccer' => 'Mini Soccer',
    ];

    protected $fillable = [
        'slug', 'name', 'sport', 'city', 'area', 'address', 'description', 'image', 'badge',
        'open_hour', 'close_hour', 'rating', 'reviews_count', 'facilities', 'rules', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'rules' => 'array',
            'is_active' => 'boolean',
            'rating' => 'float',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VenuePhoto::class)->orderBy('sort')->orderBy('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(VenueReview::class)->latest();
    }

    /**
     * Foto untuk galeri: foto tambahan bila ada, jika tidak foto utama venue.
     *
     * @return array<int, array{url: string, caption: string}>
     */
    public function getGalleryAttribute(): array
    {
        $photos = $this->photos->map(fn (VenuePhoto $p) => ['url' => $p->url, 'caption' => $p->caption ?? $this->name])->all();

        return $photos !== [] ? $photos : [['url' => $this->image_url, 'caption' => $this->name]];
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class)->where('is_active', true)->orderBy('id');
    }

    public function getSportLabelAttribute(): string
    {
        return self::SPORTS[$this->sport] ?? ucfirst($this->sport);
    }

    /** Harga mulai dari: ikut hasil withMin('courts as price_start') bila ada, jika tidak hitung dari lapangan. */
    public function getPriceStartAttribute(): int
    {
        if (array_key_exists('price_start', $this->attributes)) {
            return (int) $this->attributes['price_start'];
        }

        return (int) $this->courts->min('price_per_hour');
    }

    public function getOpenHoursLabelAttribute(): string
    {
        return sprintf('%02d:00 - %02d:00', $this->open_hour, $this->close_hour);
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image);
    }

    public function getGmapsUrlAttribute(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->name.', '.$this->address);
    }

    public function getGmapsEmbedUrlAttribute(): string
    {
        return 'https://maps.google.com/maps?q='.urlencode($this->name.', '.$this->address).'&t=&z=15&ie=UTF8&iwloc=&output=embed';
    }
}
