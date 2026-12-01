<?php

namespace App\Services\Chatbot;

use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use App\Services\BookingService;
use App\Services\VenueCatalogService;
use App\Support\Format;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\URL;

/**
 * Registri tool internal berpola MCP (Model Context Protocol) untuk asisten chatbot VenYou.
 * Menghubungkan AI langsung ke data venue, jarak lokasi, jadwal real-time, dan draf booking.
 */
class McpToolRegistry
{
    public function __construct(
        private readonly VenueCatalogService $catalog,
        private readonly BookingService $bookings,
    ) {}

    /**
     * Skema JSON Schema definisi seluruh MCP tools yang tersedia bagi model AI.
     *
     * @return array<int, array{name: string, description: string, parameters: array<string, mixed>}>
     */
    public function definitions(): array
    {
        return [
            [
                'name' => 'search_venues',
                'description' => 'Cari dan rekomendasikan venue olahraga berdasarkan cabang olahraga, kota/area, kata kunci fasilitas, batas harga, rating, dan ketersediaan jadwal pada tanggal/jam tertentu.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'sport' => [
                            'type' => 'string',
                            'enum' => ['all', 'futsal', 'badminton', 'basket', 'mini-soccer'],
                            'description' => 'Cabang olahraga yang dicari.',
                        ],
                        'city' => [
                            'type' => 'string',
                            'description' => 'Nama kota (misal: Surabaya, Sidoarjo, Malang).',
                        ],
                        'query' => [
                            'type' => 'string',
                            'description' => 'Kata kunci nama venue atau wilayah/kecamatan.',
                        ],
                        'facility' => [
                            'type' => 'string',
                            'description' => 'Fasilitas yang dicari (misal: AC, parkir, karpet, shower).',
                        ],
                        'max_price' => [
                            'type' => 'integer',
                            'description' => 'Batas tarif per jam maksimal dalam Rupiah.',
                        ],
                        'date' => [
                            'type' => 'string',
                            'description' => 'Tanggal main format YYYY-MM-DD (maksimal 7 hari ke depan).',
                        ],
                        'start_hour' => [
                            'type' => 'integer',
                            'description' => 'Jam mulai bermain (0-23), contoh 19 untuk 19:00.',
                        ],
                        'duration' => [
                            'type' => 'integer',
                            'description' => 'Durasi sewa dalam jam (1 sampai 4).',
                        ],
                        'sort' => [
                            'type' => 'string',
                            'enum' => ['recommended', 'rating', 'price_asc', 'price_desc'],
                            'description' => 'Urutan rekomendasi venue.',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'find_nearest_venues',
                'description' => 'Cari venue olahraga terdekat dari lokasi pengguna berdasarkan koordinat latitude/longitude atau nama area/kota/kampus (rumus jarak Haversine).',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'latitude' => [
                            'type' => 'number',
                            'description' => 'Garis lintang lokasi pengguna.',
                        ],
                        'longitude' => [
                            'type' => 'number',
                            'description' => 'Garis bujur lokasi pengguna.',
                        ],
                        'location_query' => [
                            'type' => 'string',
                            'description' => 'Nama area, kecamatan, kampus, atau kota patokan jika koordinat GPS belum tersedia (misal: Ketintang, UNESA, Surabaya Barat, Waru Sidoarjo, Malang).',
                        ],
                        'sport' => [
                            'type' => 'string',
                            'enum' => ['all', 'futsal', 'badminton', 'basket', 'mini-soccer'],
                            'description' => 'Filter cabang olahraga opsional.',
                        ],
                        'limit' => [
                            'type' => 'integer',
                            'description' => 'Jumlah maksimal venue terdekat (default 4).',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'get_venue_availability',
                'description' => 'Periksa daftar lapangan (court), tarif per jam, serta slot jam kosong secara real-time untuk sebuah venue pada tanggal dan durasi tertentu.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'venue_slug' => [
                            'type' => 'string',
                            'description' => 'Slug unik venue (contoh: arena-futsal-pro-surabaya).',
                        ],
                        'date' => [
                            'type' => 'string',
                            'description' => 'Tanggal main format YYYY-MM-DD (default hari ini).',
                        ],
                        'duration' => [
                            'type' => 'integer',
                            'description' => 'Durasi bermain dalam jam (1-4, default 1).',
                        ],
                    ],
                    'required' => ['venue_slug'],
                ],
            ],
            [
                'name' => 'prepare_booking',
                'description' => 'Validasi slot jadwal dan siapkan formulir konfirmasi data diri pemesan (nama, WhatsApp, email, catatan, persetujuan) untuk menyelesaikan booking. Selalu panggil tool ini saat pengguna ingin memesan lapangan pada venue, lapangan, tanggal, jam, dan durasi yang sudah jelas.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => [
                        'venue_slug' => [
                            'type' => 'string',
                            'description' => 'Slug venue yang ingin dipesan.',
                        ],
                        'court_id' => [
                            'type' => 'integer',
                            'description' => 'ID lapangan (court) spesifik. Jika dikosongkan, sistem memilih lapangan pertama yang tersedia pada jam tersebut.',
                        ],
                        'date' => [
                            'type' => 'string',
                            'description' => 'Tanggal main format YYYY-MM-DD.',
                        ],
                        'start_hour' => [
                            'type' => 'integer',
                            'description' => 'Jam mulai main (0-23).',
                        ],
                        'duration' => [
                            'type' => 'integer',
                            'description' => 'Durasi sewa dalam jam (1-4).',
                        ],
                    ],
                    'required' => ['venue_slug', 'date', 'start_hour', 'duration'],
                ],
            ],
            [
                'name' => 'get_my_recent_bookings',
                'description' => 'Ambil daftar reservasi terakhir milik pengguna yang sedang login agar asisten bisa menjawab pertanyaan status pesanan pelanggan.',
                'parameters' => [
                    'type' => 'object',
                    'properties' => new \stdClass,
                ],
            ],
        ];
    }

    /**
     * Eksekusi tool berdasarkan nama dan argumen dari AI, sekaligus menghasilkan metadata UI bila relevan.
     *
     * @param  array<string, mixed>  $arguments
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    public function execute(string $name, array $arguments, User $user): array
    {
        return match ($name) {
            'search_venues' => $this->searchVenues($arguments),
            'find_nearest_venues' => $this->findNearestVenues($arguments),
            'get_venue_availability' => $this->getVenueAvailability($arguments),
            'prepare_booking' => $this->prepareBooking($arguments, $user),
            'get_my_recent_bookings' => $this->getMyRecentBookings($user),
            default => [
                'result' => ['error' => "Tool '{$name}' tidak dikenali."],
                'ui' => [],
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    private function searchVenues(array $args): array
    {
        $date = $this->resolveDate($args['date'] ?? null);
        if (! $date) {
            return $this->invalidDate();
        }

        $duration = max(1, min(4, (int) ($args['duration'] ?? 1)));
        $startHour = isset($args['start_hour']) ? max(0, min(23, (int) $args['start_hour'])) : 18;

        $filters = [
            'q' => $args['query'] ?? null,
            'sport' => $args['sport'] ?? 'all',
            'city' => $args['city'] ?? 'all',
            'facility' => $args['facility'] ?? null,
            'max_price' => $args['max_price'] ?? null,
            'date' => $date->toDateString(),
            'start_hour' => sprintf('%02d:00', $startHour),
            'duration' => $duration,
            'sort' => $args['sort'] ?? 'recommended',
            'available' => isset($args['start_hour']),
        ];

        $venues = $this->catalog->getFilteredVenues($filters)->take(5);

        $cards = $venues->map(fn (Venue $v) => $this->formatVenueCard($v, null, $date->toDateString(), $duration))->values()->all();

        return [
            'result' => [
                'date' => $date->toDateString(),
                'duration_hours' => $duration,
                'count' => count($cards),
                'venues' => $cards,
            ],
            'ui' => $cards !== [] ? ['venues' => $cards] : [],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    public function findNearestVenues(array $args): array
    {
        $lat = isset($args['latitude']) && is_numeric($args['latitude']) ? (float) $args['latitude'] : null;
        $lng = isset($args['longitude']) && is_numeric($args['longitude']) ? (float) $args['longitude'] : null;
        $locationQuery = trim((string) ($args['location_query'] ?? ''));
        $referenceLabel = null;

        if (($lat === null || $lng === null) && $locationQuery !== '') {
            $resolved = $this->resolveAreaCoordinates($locationQuery);
            if ($resolved !== null) {
                $lat = $resolved['lat'];
                $lng = $resolved['lng'];
                $referenceLabel = $resolved['label'];
            }
        }

        if ($lat === null || $lng === null) {
            return [
                'result' => [
                    'needs_location' => true,
                    'message' => 'Koordinat lokasi pengguna belum tersedia. Aktifkan GPS browser atau sebutkan area/kecamatan/kota patokan kamu (mis. Ketintang, Surabaya Barat, Sidoarjo, atau Malang).',
                ],
                'ui' => ['request_location' => true],
            ];
        }

        $limit = max(1, min(6, (int) ($args['limit'] ?? 4)));
        $sport = $args['sport'] ?? 'all';

        $query = Venue::query()
            ->where('is_active', true)
            ->with('courts')
            ->withMin(['courts as price_start' => fn ($q) => $q->where('is_active', true)], 'price_per_hour');

        if ($sport !== 'all' && array_key_exists($sport, Venue::SPORTS)) {
            $query->where('sport', $sport);
        }

        $today = now()->toDateString();

        $ranked = $query->get()
            ->map(function (Venue $venue) use ($lat, $lng, $today) {
                $distance = ($venue->latitude !== null && $venue->longitude !== null)
                    ? $this->haversineKm($lat, $lng, (float) $venue->latitude, (float) $venue->longitude)
                    : null;

                return [
                    'venue' => $venue,
                    'distance_km' => $distance,
                    'card' => $this->formatVenueCard($venue, $distance, $today, 1),
                ];
            })
            ->sortBy(fn (array $item) => $item['distance_km'] ?? 999999.0)
            ->take($limit)
            ->values();

        $cards = $ranked->pluck('card')->all();

        return [
            'result' => [
                'reference_area' => $referenceLabel,
                'user_coordinates' => ['latitude' => $lat, 'longitude' => $lng],
                'count' => count($cards),
                'venues' => $cards,
            ],
            'ui' => $cards !== [] ? ['venues' => $cards] : [],
        ];
    }

    /**
     * Peta koordinat referensi area populer agar pencarian terdekat tetap bekerja tanpa GPS.
     *
     * @return array{lat: float, lng: float, label: string}|null
     */
    private function resolveAreaCoordinates(string $query): ?array
    {
        $needle = mb_strtolower($query);

        $presets = [
            'ketintang' => ['lat' => -7.3137, 'lng' => 112.7279, 'label' => 'Ketintang / UNESA'],
            'unesa' => ['lat' => -7.3137, 'lng' => 112.7279, 'label' => 'UNESA Ketintang'],
            'lidah' => ['lat' => -7.3009, 'lng' => 112.6719, 'label' => 'Lidah Wetan / UNESA'],
            'wonocolo' => ['lat' => -7.3225, 'lng' => 112.7420, 'label' => 'Wonocolo / Jemursari'],
            'jemursari' => ['lat' => -7.3228, 'lng' => 112.7484, 'label' => 'Jemursari, Surabaya Selatan'],
            'dukuh pakis' => ['lat' => -7.2912, 'lng' => 112.7116, 'label' => 'Dukuh Pakis, Surabaya Barat'],
            'sungkono' => ['lat' => -7.2912, 'lng' => 112.7116, 'label' => 'Mayjen Sungkono, Surabaya Barat'],
            'rungkut' => ['lat' => -7.3210, 'lng' => 112.7813, 'label' => 'Rungkut / MERR'],
            'merr' => ['lat' => -7.3210, 'lng' => 112.7813, 'label' => 'MERR Surabaya Timur'],
            'kenjeran' => ['lat' => -7.2465, 'lng' => 112.7963, 'label' => 'Kenjeran, Surabaya Utara'],
            'waru' => ['lat' => -7.3568, 'lng' => 112.7430, 'label' => 'Waru, Sidoarjo'],
            'sidoarjo' => ['lat' => -7.4478, 'lng' => 112.7183, 'label' => 'Sidoarjo'],
            'lowokwaru' => ['lat' => -7.9439, 'lng' => 112.6153, 'label' => 'Lowokwaru, Malang'],
            'suhat' => ['lat' => -7.9439, 'lng' => 112.6153, 'label' => 'Soekarno Hatta, Malang'],
            'malang' => ['lat' => -7.9666, 'lng' => 112.6326, 'label' => 'Kota Malang'],
            'surabaya barat' => ['lat' => -7.2892, 'lng' => 112.6850, 'label' => 'Surabaya Barat'],
            'surabaya timur' => ['lat' => -7.2850, 'lng' => 112.7830, 'label' => 'Surabaya Timur'],
            'surabaya selatan' => ['lat' => -7.3230, 'lng' => 112.7350, 'label' => 'Surabaya Selatan'],
            'surabaya utara' => ['lat' => -7.2350, 'lng' => 112.7550, 'label' => 'Surabaya Utara'],
            'surabaya' => ['lat' => -7.2575, 'lng' => 112.7521, 'label' => 'Surabaya Pusat'],
        ];

        foreach ($presets as $key => $coords) {
            if (str_contains($needle, $key)) {
                return $coords;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    private function getVenueAvailability(array $args): array
    {
        $slugOrName = trim((string) ($args['venue_slug'] ?? ''));
        $venue = $this->findActiveVenue($slugOrName);

        if (! $venue) {
            return [
                'result' => ['error' => "Venue '{$slugOrName}' tidak ditemukan."],
                'ui' => [],
            ];
        }

        $date = $this->resolveDate($args['date'] ?? null);
        if (! $date) {
            return $this->invalidDate();
        }

        $duration = max(1, min(4, (int) ($args['duration'] ?? 1)));
        $grid = $this->bookings->slotGrid($venue, $date, $duration);

        $courtsData = collect($grid)->map(function (array $row) {
            /** @var Court $court */
            $court = $row['court'];
            $availableHours = collect($row['slots'])
                ->filter(fn (array $s) => $s['state'] === BookingService::STATE_AVAILABLE)
                ->map(fn (array $s) => ['hour' => $s['hour'], 'label' => $s['label']])
                ->values()
                ->all();

            return [
                'court_id' => $court->id,
                'name' => $court->name,
                'surface' => $court->surface,
                'price_per_hour' => (int) $court->price_per_hour,
                'price_formatted' => Format::rupiah($court->price_per_hour),
                'available_start_hours' => $availableHours,
            ];
        })->values()->all();

        return [
            'result' => [
                'venue_slug' => $venue->slug,
                'venue_name' => $venue->name,
                'sport' => $venue->sport_label,
                'address' => $venue->address,
                'date' => $date->toDateString(),
                'date_label' => Format::dateLong($date),
                'duration_hours' => $duration,
                'open_hours' => $venue->open_hours_label,
                'courts' => $courtsData,
            ],
            'ui' => ['venues' => [$this->formatVenueCard($venue, null, $date->toDateString(), $duration)]],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    private function prepareBooking(array $args, User $user): array
    {
        $slugOrName = trim((string) ($args['venue_slug'] ?? ''));
        $venue = $this->findActiveVenue($slugOrName);

        if (! $venue) {
            return [
                'result' => ['error' => "Venue '{$slugOrName}' tidak ditemukan atau sedang nonaktif."],
                'ui' => [],
            ];
        }

        // Tanggal wajib eksplisit: draf pesanan tidak boleh diam-diam jatuh ke hari ini.
        $date = blank($args['date'] ?? null) ? null : $this->resolveDate($args['date']);
        if (! $date) {
            return $this->invalidDate();
        }

        $duration = max(1, min(4, (int) ($args['duration'] ?? 1)));
        $startHour = max(0, min(23, (int) ($args['start_hour'] ?? 0)));

        $occupied = $this->bookings->occupiedHours($venue->courts->pluck('id')->all(), $date);
        $requestedCourtId = isset($args['court_id']) ? (int) $args['court_id'] : null;

        /** @var Court|null $selectedCourt */
        $selectedCourt = null;
        if ($requestedCourtId) {
            $candidate = $venue->courts->firstWhere('id', $requestedCourtId);
            if ($candidate && $this->bookings->slotState($venue, $date, $startHour, $duration, $occupied[$candidate->id] ?? []) === BookingService::STATE_AVAILABLE) {
                $selectedCourt = $candidate;
            }
        } else {
            foreach ($venue->courts as $court) {
                if ($this->bookings->slotState($venue, $date, $startHour, $duration, $occupied[$court->id] ?? []) === BookingService::STATE_AVAILABLE) {
                    $selectedCourt = $court;
                    break;
                }
            }
        }

        if (! $selectedCourt) {
            return [
                'result' => [
                    'available' => false,
                    'error' => sprintf('Slot %s (%d jam) pada tanggal %s di %s sudah tidak tersedia. Sarankan jam atau lapangan lain dari get_venue_availability.', Format::hour($startHour), $duration, $date->toDateString(), $venue->name),
                ],
                'ui' => [],
            ];
        }

        $total = $selectedCourt->price_per_hour * $duration;
        $timeRange = Format::hour($startHour).' – '.Format::hour($startHour + $duration);

        $draft = [
            'venue_id' => $venue->id,
            'venue_slug' => $venue->slug,
            'venue_name' => $venue->name,
            'sport_label' => $venue->sport_label,
            'court_id' => $selectedCourt->id,
            'court_name' => $selectedCourt->name,
            'date' => $date->toDateString(),
            'date_label' => Format::dateLong($date),
            'start_hour' => $startHour,
            'duration' => $duration,
            'time_range' => $timeRange,
            'price_per_hour' => (int) $selectedCourt->price_per_hour,
            'total_amount' => $total,
            'total_formatted' => Format::rupiah($total),
            'hold_minutes' => (int) config('venyou.booking_hold_minutes', 30),
            'defaults' => [
                'customer_name' => $user->name,
                'customer_phone' => $user->phone ?? '',
                'customer_email' => $user->email,
            ],
            'checkout_url' => route('booking.checkout', [
                'court_id' => $selectedCourt->id,
                'date' => $date->toDateString(),
                'start_hour' => $startHour,
                'duration' => $duration,
            ]),
        ];

        return [
            'result' => [
                'ready_for_customer_details' => true,
                'summary' => "{$venue->name} - {$selectedCourt->name}, {$draft['date_label']} ({$timeRange}), total {$draft['total_formatted']}",
                'instruction' => 'Kartu formulir data diri pemesan telah ditampilkan ke pengguna. Minta pengguna melengkapi/memastikan nama lengkap, nomor WhatsApp, email, catatan opsional, dan menyetujui S&K pada kartu tersebut untuk menyelesaikan pemesanan.',
            ],
            'ui' => ['booking_draft' => $draft],
        ];
    }

    /**
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    private function getMyRecentBookings(User $user): array
    {
        $items = $user->bookings()
            ->with('court.venue')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function (Booking $b) {
                $status = $b->displayStatus();

                return [
                    'code' => $b->code,
                    'venue' => $b->court?->venue?->name,
                    'court' => $b->court?->name,
                    'date' => Format::dateLong($b->booking_date),
                    'time' => substr((string) $b->start_time, 0, 5).' – '.substr((string) $b->end_time, 0, 5),
                    'total' => Format::rupiah($b->total_amount),
                    'status' => Booking::statusLabel($status),
                    'url' => URL::signedRoute('booking.show', ['booking' => $b->code]),
                ];
            })
            ->all();

        return [
            'result' => [
                'count' => count($items),
                'bookings' => $items,
                'profile_bookings_url' => route('bookings.index'),
            ],
            'ui' => $items !== [] ? ['bookings' => $items] : [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatVenueCard(Venue $venue, ?float $distanceKm, string $date, int $duration): array
    {
        $availability = $venue->getAttribute('availability');

        return [
            'slug' => $venue->slug,
            'name' => $venue->name,
            'sport' => $venue->sport_label,
            'city' => $venue->city,
            'area' => $venue->area,
            'address' => $venue->address,
            'rating' => (float) $venue->rating,
            'price_start' => $venue->price_start,
            'price_formatted' => Format::rupiah($venue->price_start).'/jam',
            'open_hours' => $venue->open_hours_label,
            'facilities' => array_slice($venue->facilities ?? [], 0, 4),
            'distance_km' => $distanceKm !== null ? round($distanceKm, 1) : null,
            'courts_free' => is_array($availability) ? ($availability['courts_free'] ?? null) : null,
            'url' => route('venues.show', ['venue' => $venue->slug, 'date' => $date, 'duration' => $duration]),
            'gmaps_url' => $venue->gmaps_url,
        ];
    }

    private function findActiveVenue(string $slugOrName): ?Venue
    {
        if ($slugOrName === '') {
            return null;
        }

        $exact = Venue::query()->where('is_active', true)->where('slug', $slugOrName)->with('courts')->first();
        if ($exact) {
            return $exact;
        }

        $keyword = '%'.addcslashes(mb_strtolower($slugOrName), '%_\\').'%';

        return Venue::query()
            ->where('is_active', true)
            ->whereRaw('LOWER(name) LIKE ?', [$keyword])
            ->with('courts')
            ->first();
    }

    /**
     * Tanggal kosong berarti hari ini. Format salah, tanggal lewat, atau di luar jendela pemesanan
     * menghasilkan null agar AI memberi tahu pengguna, bukan diam-diam mengganti tanggalnya.
     */
    private function resolveDate(mixed $input): ?CarbonImmutable
    {
        if (blank($input)) {
            return CarbonImmutable::today();
        }

        if (! is_string($input) || ! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $input, $m) || ! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return null;
        }

        $parsed = CarbonImmutable::create((int) $m[1], (int) $m[2], (int) $m[3]);

        if ($parsed->isBefore(CarbonImmutable::today()) || $parsed->isAfter($this->lastBookableDate())) {
            return null;
        }

        return $parsed;
    }

    private function lastBookableDate(): CarbonImmutable
    {
        return CarbonImmutable::today()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1);
    }

    /**
     * @return array{result: array<string, mixed>, ui: array<string, mixed>}
     */
    private function invalidDate(): array
    {
        return [
            'result' => ['error' => sprintf(
                'Tanggal tidak valid. Pemesanan hanya tersedia dari %s sampai %s (format YYYY-MM-DD). Beri tahu pengguna dan minta tanggal lain.',
                CarbonImmutable::today()->toDateString(),
                $this->lastBookableDate()->toDateString(),
            )],
            'ui' => [],
        ];
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLon / 2) ** 2);

        return 2 * $earthRadiusKm * atan2(sqrt($a), sqrt(1 - $a));
    }
}
