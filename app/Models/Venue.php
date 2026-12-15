<?php

namespace App\Models;

use App\Services\ImageCompressionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Venue extends Model
{
    public const SPORTS = [
        'futsal' => 'Futsal',
        'badminton' => 'Badminton',
        'basket' => 'Basket',
        'mini-soccer' => 'Mini Soccer',
    ];

    protected $fillable = [
        'slug', 'name', 'sport', 'city', 'area', 'address', 'latitude', 'longitude', 'description', 'image',
        'open_hour', 'close_hour', 'rating', 'reviews_count', 'facilities', 'rules', 'is_active', 'is_partner',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'rules' => 'array',
            'is_active' => 'boolean',
            'is_partner' => 'boolean',
            'rating' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /** Belum mitra hanya bila ditandai begitu; venue lama dan baru dianggap mitra. */
    public function isBookable(): bool
    {
        return $this->is_partner !== false;
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VenuePhoto::class)->orderBy('sort')->orderBy('id');
    }

    /** Semua ulasan termasuk yang disembunyikan, untuk moderasi admin. */
    public function allReviews(): HasMany
    {
        return $this->hasMany(VenueReview::class)->latest();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(VenueReview::class)->visible()->latest();
    }

    /**
     * Foto untuk galeri: foto tambahan bila ada, jika tidak foto utama venue.
     *
     * @return array<int, array{url: string, thumb: string, caption: string}>
     */
    public function getGalleryAttribute(): array
    {
        $photos = $this->photos->map(fn (VenuePhoto $p) => ['url' => $p->url, 'thumb' => $p->thumb_url, 'caption' => $p->caption ?? $this->name])->all();

        return $photos !== [] ? $photos : [['url' => $this->image_url, 'thumb' => $this->thumb_url, 'caption' => $this->name]];
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class)->where('is_active', true)->orderBy('id');
    }

    public function allCourts(): HasMany
    {
        return $this->hasMany(Court::class)->orderBy('id');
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

    /** Thumbnail ringan untuk kartu/daftar; jatuh ke gambar utama bila thumbnail belum ada. */
    public function getThumbUrlAttribute(): string
    {
        if ($this->image && str_starts_with($this->image, 'venues/')) {
            $thumb = app(ImageCompressionService::class)->thumbPath($this->image);

            if (Storage::disk('public')->exists($thumb)) {
                return asset('storage/'.$thumb);
            }
        }

        // Gambar bawaan (public/images/venue-*) punya varian kartu 640x480 yang jauh lebih ringan.
        if ($this->image && str_starts_with($this->image, 'images/')) {
            $card = preg_replace('/\.(jpe?g|png|webp)$/i', '-card.webp', $this->image);

            if ($card !== $this->image && file_exists(public_path($card))) {
                return asset($card);
            }
        }

        return $this->image_url;
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('images/hero-arena.jpg');
        }

        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'venues/')) {
            return asset('storage/'.$this->image);
        }

        return asset($this->image);
    }

    public function getGmapsUrlAttribute(): string
    {
        if ($this->latitude && $this->longitude) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->name.', '.$this->address);
    }

    public function getGmapsEmbedUrlAttribute(): string
    {
        if ($this->latitude && $this->longitude) {
            return "https://maps.google.com/maps?q={$this->latitude},{$this->longitude}&t=&z=16&ie=UTF8&iwloc=&output=embed";
        }

        return 'https://maps.google.com/maps?q='.urlencode($this->name.', '.$this->address).'&t=&z=15&ie=UTF8&iwloc=&output=embed';
    }
}
