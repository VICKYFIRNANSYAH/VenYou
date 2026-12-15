<?php

namespace App\Services;

use App\Models\Venue;
use App\Support\Geo;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Katalog venue: pencarian, filter, pengurutan, dan ketersediaan nyata per tanggal & jam.
 */
class VenueCatalogService
{
    public function __construct(private readonly BookingService $bookings) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Venue>
     */
    public function getFilteredVenues(array $filters): Collection
    {
        $date = CarbonImmutable::parse($filters['date']);
        $duration = (int) $filters['duration'];
        $startHour = (int) substr((string) $filters['start_hour'], 0, 2);

        $query = Venue::query()
            ->where('is_active', true)
            ->with('courts')
            ->withMin(['courts as price_start' => fn ($q) => $q->where('is_active', true)], 'price_per_hour');

        if (! empty($filters['q'])) {
            $keyword = '%'.addcslashes(mb_strtolower(trim((string) $filters['q'])), '%_\\').'%';
            $query->where(function ($q) use ($keyword) {
                foreach (['name', 'city', 'area', 'address', 'sport'] as $column) {
                    $q->orWhereRaw("LOWER({$column}) LIKE ?", [$keyword]);
                }
            });
        }

        if (! empty($filters['sport']) && $filters['sport'] !== 'all') {
            $query->where('sport', $filters['sport']);
        }

        if (! empty($filters['city']) && $filters['city'] !== 'all') {
            $query->whereRaw('LOWER(city) = ?', [mb_strtolower((string) $filters['city'])]);
        }

        $venues = $query->get();

        if (! empty($filters['max_price'])) {
            $venues = $venues->filter(fn (Venue $v) => $v->isBookable() && $v->price_start <= (int) $filters['max_price']);
        }

        if (! empty($filters['facility'])) {
            $needle = mb_strtolower((string) $filters['facility']);
            $venues = $venues->filter(fn (Venue $v) => collect($v->facilities)
                ->contains(fn ($f) => str_contains(mb_strtolower((string) $f), $needle)));
        }

        if (isset($filters['lat'], $filters['lng'])) {
            $venues->each(fn (Venue $v) => $v->setAttribute('distance_km', $v->latitude !== null && $v->longitude !== null
                ? Geo::distanceKm($filters['lat'], $filters['lng'], (float) $v->latitude, (float) $v->longitude)
                : null));
        }

        // Ketersediaan nyata untuk tanggal, jam mulai, dan durasi yang dipilih
        $venues->each(function (Venue $venue) use ($date, $startHour, $duration) {
            $venue->setAttribute('availability', $this->bookings->venueAvailability($venue, $date, $startHour, $duration));
        });

        if (! empty($filters['time_session']) && $filters['time_session'] !== 'all') {
            [$from, $to] = match ($filters['time_session']) {
                'morning' => [6, 12],
                'afternoon' => [12, 18],
                default => [18, 24],
            };
            $venues = $venues->filter(fn (Venue $v) => collect($v->availability['free_hours'])
                ->contains(fn ($h) => $h >= $from && $h < $to));
        }

        if (! empty($filters['available'])) {
            $venues = $venues->filter(fn (Venue $v) => $v->availability['courts_free'] > 0);
        }

        $venues = match ($filters['sort'] ?? 'recommended') {
            'price_asc' => $venues->sortBy(fn (Venue $v) => $v->isBookable() ? $v->price_start : PHP_INT_MAX),
            'price_desc' => $venues->sortByDesc('price_start'),
            'rating' => $venues->sortByDesc('rating'),
            'nearest' => $venues->sortBy(fn (Venue $v) => $v->distance_km ?? PHP_FLOAT_MAX),
            default => $venues->sortByDesc('reviews_count'),
        };

        return $venues->values();
    }

    /** @return array<int, array{key: string, label: string}> */
    public function getSportsCategories(): array
    {
        return collect([['key' => 'all', 'label' => 'Semua Cabang']])
            ->merge(collect(Venue::SPORTS)->map(fn ($label, $key) => ['key' => $key, 'label' => $label])->values())
            ->all();
    }

    /** @return array<int, string> */
    public function getAvailableCities(): array
    {
        return Venue::query()->where('is_active', true)->orderBy('city')->distinct()->pluck('city')->all();
    }

    /** @return array<int, array{key: string, label: string, time: string}> */
    public function getTimeSessions(): array
    {
        return [
            ['key' => 'all', 'label' => 'Semua Jam', 'time' => '06:00 - 24:00'],
            ['key' => 'morning', 'label' => 'Pagi', 'time' => '06:00 - 12:00'],
            ['key' => 'afternoon', 'label' => 'Siang / Sore', 'time' => '12:00 - 18:00'],
            ['key' => 'night', 'label' => 'Malam (Prime Time)', 'time' => '18:00 - 24:00'],
        ];
    }

    /** @return array<int, int> */
    public function getAvailableDurations(): array
    {
        return [1, 2, 3, 4];
    }
}
