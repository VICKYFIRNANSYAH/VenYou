<?php

namespace App\Http\Controllers;

use App\Http\Requests\VenueCatalogRequest;
use App\Models\Venue;
use App\Services\BookingService;
use App\Services\VenueCatalogService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class VenueCatalogController extends Controller
{
    public function __construct(
        private readonly VenueCatalogService $catalog,
        private readonly BookingService $bookings,
    ) {}

    /** Katalog venue: pencarian, filter, dan ketersediaan nyata per tanggal. */
    public function index(VenueCatalogRequest $request): View
    {
        $filters = $request->filters();
        $venues = $this->catalog->getFilteredVenues($filters);
        $todaySlots = $this->catalog->getTodayCourtSlots($venues, $filters, 7);

        return view('venues.index', [
            'venues' => $venues,
            'todaySlots' => $todaySlots,
            'categories' => $this->catalog->getSportsCategories(),
            'cities' => $this->catalog->getAvailableCities(),
            'timeSessions' => $this->catalog->getTimeSessions(),
            'durations' => $this->catalog->getAvailableDurations(),
            'activeFilters' => $filters,
            'totalResults' => $venues->count(),
        ]);
    }

    /** Detail venue: galeri, tabel jadwal semua lapangan, lokasi, aturan, dan ulasan. */
    public function show(Venue $venue, VenueCatalogRequest $request): View
    {
        abort_unless($venue->is_active, 404);

        $filters = $request->filters();
        $date = CarbonImmutable::parse($filters['date']);

        $venue->load(['courts', 'photos', 'reviews' => fn ($q) => $q->limit(6)]);

        // Datang dari katalog dengan jam & durasi pilihan: langsung tandai rentang jam di tabel jadwal.
        $preselect = $request->filled('start_hour')
            ? $this->bookings->preselect($venue, $date, (int) substr($filters['start_hour'], 0, 2), $filters['duration'])
            : null;

        return view('venues.show', [
            'venue' => $venue,
            'date' => $date,
            'days' => collect(range(0, max(1, (int) config('venyou.booking_window_days', 7)) - 1))->map(fn (int $i) => CarbonImmutable::today()->addDays($i)),
            'grid' => $this->bookings->slotGrid($venue, $date, 1),
            'hours' => range($venue->open_hour, $venue->close_hour - 1),
            'maxHours' => 4,
            'preselect' => $preselect,
        ]);
    }
}
