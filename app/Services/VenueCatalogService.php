<?php

namespace App\Services;

use App\Models\Venue;
use App\Support\Format;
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
            $venues = $venues->filter(fn (Venue $v) => $v->price_start <= (int) $filters['max_price']);
        }

        if (! empty($filters['facility'])) {
            $needle = mb_strtolower((string) $filters['facility']);
            $venues = $venues->filter(fn (Venue $v) => collect($v->facilities)
                ->contains(fn ($f) => str_contains(mb_strtolower((string) $f), $needle)));
        }

        // Ketersediaan nyata untuk tanggal, jam mulai, dan durasi yang dipilih
        $venues->each(function (Venue $venue) use ($date, $startHour, $duration) {
            $venue->setAttribute('availability', $this->bookings->venueAvailability($venue, $date, $startHour, $duration));
            $venue->setAttribute('surface_summary', $this->summarizeSurfaces($venue));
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
            'price_asc' => $venues->sortBy('price_start'),
            'price_desc' => $venues->sortByDesc('price_start'),
            'rating' => $venues->sortByDesc('rating'),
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

    /**
     * Daftar ringkas slot lapangan (kosong/terisi) untuk panel "Jam kosong hari ini" di katalog.
     * Menggunakan satu query batch untuk jam terpakai agar bebas N+1.
     *
     * @param  Collection<int, Venue>  $venues
     * @param  array<string, mixed>  $filters
     * @return array<int, array{court_name: string, venue_name: string, sport_label: string, time_label: string, is_free: bool, status_label: string, url: string}>
     */
    public function getTodayCourtSlots(Collection $venues, array $filters, int $limit = 7): array
    {
        if ($venues->isEmpty()) {
            return [];
        }

        $date = CarbonImmutable::parse($filters['date']);
        $startHour = (int) substr((string) $filters['start_hour'], 0, 2);
        $duration = (int) $filters['duration'];
        $onlyAvailable = ! empty($filters['available']);

        $courtIds = $venues->flatMap(fn (Venue $v) => $v->courts->pluck('id'))->all();
        $occupied = $this->bookings->occupiedHours($courtIds, $date);

        $slots = [];
        $firstHour = $date->isToday() ? max($startHour, now()->hour + 1) : $startHour;
        $candidateHours = collect(range(min($firstHour, 22), 22))
            ->filter(fn (int $h) => $h >= 0 && $h <= 23)
            ->values();

        foreach ($candidateHours as $hour) {
            foreach ($venues as $venue) {
                foreach ($venue->courts as $court) {
                    $state = $this->bookings->slotState($venue, $date, $hour, $duration, $occupied[$court->id] ?? []);

                    if (! in_array($state, [BookingService::STATE_AVAILABLE, BookingService::STATE_BOOKED], true)) {
                        continue;
                    }

                    $isFree = $state === BookingService::STATE_AVAILABLE;
                    if ($onlyAvailable && ! $isFree) {
                        continue;
                    }

                    $slots[] = [
                        'court_name' => $court->name,
                        'venue_name' => $venue->name,
                        'sport_label' => $venue->sport_label,
                        'time_label' => sprintf('%02d:00–%02d:00', $hour, $hour + $duration),
                        'is_free' => $isFree,
                        'status_label' => $isFree ? 'KOSONG' : 'TERISI',
                        'url' => route('venues.show', [
                            'venue' => $venue->slug,
                            'date' => $date->toDateString(),
                            'start_hour' => Format::hour($hour),
                            'duration' => $duration,
                        ]).'#jadwal',
                    ];

                    if (count($slots) >= $limit) {
                        return $slots;
                    }
                }
            }
        }

        return $slots;
    }

    /** Ringkasan permukaan lapangan aktif milik venue untuk kolom tabel katalog. */
    private function summarizeSurfaces(Venue $venue): string
    {
        $surfaces = $venue->courts
            ->pluck('surface')
            ->filter()
            ->map(fn (string $s) => trim((string) preg_replace('/\s*\([^)]*\)/', '', $s)))
            ->filter()
            ->unique()
            ->values();

        if ($surfaces->isEmpty()) {
            return 'Standar Arena';
        }

        $primary = (string) $surfaces->first();

        return $surfaces->count() > 1
            ? $primary.' (+'.($surfaces->count() - 1).')'
            : $primary;
    }
}
