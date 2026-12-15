<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use App\Services\ImageCompressionService;
use App\Support\Demo\DemoData;
use App\Support\GoogleMapsLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function __construct(
        protected ImageCompressionService $imageOptimizer
    ) {}

    public function index(): View
    {
        $paginator = null;

        if (Venue::exists()) {
            $paginator = Venue::with(['allCourts', 'photos', 'allReviews.user'])->orderBy('name')->paginate(12)->withQueryString();
            $venues = collect($paginator->items())->map(function (Venue $v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'slug' => $v->slug,
                    'sport' => $v->sport,
                    'sport_label' => $v->sport_label ?? ucfirst($v->sport),
                    'courts' => $v->allCourts->count(),
                    'courts_list' => $v->allCourts,
                    'city' => $v->city,
                    'area' => $v->area,
                    'address' => $v->address,
                    'latitude' => $v->latitude,
                    'longitude' => $v->longitude,
                    'description' => $v->description,
                    'facilities' => $v->facilities ?? [],
                    'rules' => $v->rules ?? [],
                    'open_hour' => $v->open_hour,
                    'close_hour' => $v->close_hour,
                    'open_hours_label' => $v->open_hours_label,
                    'price' => $v->allCourts->min('price_per_hour') ?? 0,
                    'occupancy' => $v->is_active ? 75 : 0,
                    'status' => $v->is_active ? 'active' : 'maintenance',
                    'is_active' => $v->is_active,
                    'is_partner' => $v->isBookable(),
                    'image' => $v->image,
                    'image_url' => $v->image_url,
                    'thumb_url' => $v->thumb_url,
                    'rating' => $v->rating,
                    'reviews_count' => $v->reviews_count ?? 0,
                    'reviews_list' => $v->allReviews->map(fn ($r) => [
                        'id' => $r->id,
                        'reviewer_name' => $r->reviewer_name ?? $r->user?->name ?? 'Customer',
                        'rating' => (int) $r->rating,
                        'comment' => $r->comment,
                        'is_visible' => (bool) $r->is_visible,
                        'created_at' => $r->created_at?->format('d M Y'),
                    ])->values()->all(),
                    'gmaps_url' => $v->gmaps_url,
                    'photos' => $v->photos,
                ];
            })->all();
        } else {
            $venues = DemoData::preview(function () {
                return collect(DemoData::venues())->map(function ($v, $i) {
                    return array_merge([
                        'id' => $i + 1,
                        'slug' => '',
                        'sport_label' => ucfirst($v['sport']),
                        'city' => 'Surabaya',
                        'address' => $v['area'],
                        'latitude' => -7.2575,
                        'longitude' => 112.7521,
                        'description' => 'Venue olahraga fasilitas lengkap.',
                        'facilities' => ['Toilet', 'Parkir', 'WiFi'],
                        'rules' => ['Gunakan sepatu olahraga'],
                        'open_hour' => 8,
                        'close_hour' => 22,
                        'open_hours_label' => '08:00 - 22:00',
                        'courts_list' => [],
                        'image_url' => asset($v['image']),
                    ], $v);
                })->all();
            });
        }

        $cities = collect($venues)->pluck('city')->filter()->unique()->values()->all();

        return view('admin.venues.index', [
            'venues' => $venues,
            'paginator' => $paginator,
            'sports' => Venue::SPORTS,
            'cities' => $cities,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sport' => ['required', 'string', 'in:'.implode(',', array_keys(Venue::SPORTS))],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'open_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'close_hour' => ['required', 'integer', 'min:1', 'max:24'],
            'description' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable'],
            'rules' => ['nullable'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
            'is_active' => ['required', 'boolean'],
            'initial_court_name' => ['nullable', 'string', 'max:255'],
            'initial_court_surface' => ['nullable', 'string', 'max:100'],
            'initial_court_price' => ['nullable', 'integer', 'min:10000'],
        ], [
            'image.max' => 'Ukuran file foto maksimal adalah 5MB.',
            'image.image' => 'File harus berupa gambar.',
            'image.dimensions' => 'Dimensi foto terlalu besar (maksimal 8000x8000 piksel).',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
        ]);

        $facilitiesArray = [];
        if (is_array($request->input('facilities'))) {
            $facilitiesArray = array_values(array_filter(array_map('trim', $request->input('facilities'))));
        } elseif (is_string($request->input('facilities')) && ! empty($request->input('facilities'))) {
            $facilitiesArray = array_values(array_filter(array_map('trim', explode(',', $request->input('facilities')))));
        }

        if (empty($facilitiesArray)) {
            $facilitiesArray = ['Toilet', 'Parkir'];
        }

        $rulesArray = [];
        if (is_array($request->input('rules'))) {
            $rulesArray = array_values(array_filter(array_map('trim', $request->input('rules'))));
        } elseif (is_string($request->input('rules')) && ! empty($request->input('rules'))) {
            $rulesArray = array_values(array_filter(array_map('trim', explode("\n", $request->input('rules')))));
        }

        if (empty($rulesArray)) {
            $rulesArray = ['Wajib menggunakan sepatu olahraga', 'Dilarang merokok di area lapangan'];
        }

        $slug = Str::slug($validated['name']);
        if (Venue::where('slug', $slug)->exists()) {
            $slug .= '-'.uniqid();
        }

        $imagePath = 'images/venue-'.$validated['sport'].'.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $this->imageOptimizer->compressAndStore($request->file('image'), 'venues');
        }

        $venue = Venue::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'sport' => $validated['sport'],
            'city' => $validated['city'],
            'area' => $validated['area'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'open_hour' => $validated['open_hour'],
            'close_hour' => $validated['close_hour'],
            'description' => $validated['description'] ?? 'Venue olahraga berkualitas dengan fasilitas lengkap.',
            'facilities' => $facilitiesArray,
            'rules' => $rulesArray,
            'image' => $imagePath,
            'is_active' => (bool) $validated['is_active'],
            'rating' => 0,
            'reviews_count' => 0,
        ]);

        // Buat 1 lapangan awal
        Court::create([
            'venue_id' => $venue->id,
            'name' => ! empty($validated['initial_court_name']) ? $validated['initial_court_name'] : 'Lapangan 1',
            'surface' => ! empty($validated['initial_court_surface']) ? $validated['initial_court_surface'] : 'Vinyl',
            'size' => 'Standar',
            'price_per_hour' => ! empty($validated['initial_court_price']) ? (int) $validated['initial_court_price'] : 100000,
            'is_active' => true,
        ]);

        return back()->with('success', "Venue {$venue->name} berhasil didaftarkan beserta lapangan utamanya.");
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sport' => ['required', 'string', 'in:'.implode(',', array_keys(Venue::SPORTS))],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'open_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'close_hour' => ['required', 'integer', 'min:1', 'max:24'],
            'description' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable'],
            'rules' => ['nullable'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
            'is_active' => ['required', 'boolean'],
            'is_partner' => ['sometimes', 'boolean'],
        ], [
            'image.max' => 'Ukuran file foto maksimal adalah 5MB.',
            'image.image' => 'File harus berupa gambar.',
            'image.dimensions' => 'Dimensi foto terlalu besar (maksimal 8000x8000 piksel).',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
        ]);

        $facilitiesArray = [];
        if (is_array($request->input('facilities'))) {
            $facilitiesArray = array_values(array_filter(array_map('trim', $request->input('facilities'))));
        } elseif (is_string($request->input('facilities')) && ! empty($request->input('facilities'))) {
            $facilitiesArray = array_values(array_filter(array_map('trim', explode(',', $request->input('facilities')))));
        }

        $rulesArray = [];
        if (is_array($request->input('rules'))) {
            $rulesArray = array_values(array_filter(array_map('trim', $request->input('rules'))));
        } elseif (is_string($request->input('rules')) && ! empty($request->input('rules'))) {
            $rulesArray = array_values(array_filter(array_map('trim', explode("\n", $request->input('rules')))));
        }

        $imagePath = $venue->image;
        if ($request->hasFile('image')) {
            if ($venue->image && str_starts_with($venue->image, 'venues/')) {
                $this->imageOptimizer->delete($venue->image);
            }
            $imagePath = $this->imageOptimizer->compressAndStore($request->file('image'), 'venues');
        }

        $venue->update([
            'name' => $validated['name'],
            'sport' => $validated['sport'],
            'city' => $validated['city'],
            'area' => $validated['area'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? $venue->latitude,
            'longitude' => $validated['longitude'] ?? $venue->longitude,
            'open_hour' => $validated['open_hour'],
            'close_hour' => $validated['close_hour'],
            'description' => $validated['description'],
            'facilities' => $facilitiesArray,
            'rules' => $rulesArray,
            'image' => $imagePath,
            'is_active' => (bool) $validated['is_active'],
            'is_partner' => $request->boolean('is_partner', $venue->isBookable()),
        ]);

        return back()->with('success', "Pengaturan venue {$venue->name} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $venue->update(['is_active' => (bool) $validated['is_active']]);
        $statusText = $venue->is_active ? 'diaktifkan' : 'dinonaktifkan (pemeliharaan)';

        return back()->with('success', "Status operasional venue {$venue->name} berhasil {$statusText}.");
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'action' => ['required', 'string', 'in:activate,deactivate,delete'],
        ]);

        $needed = $validated['action'] === 'delete' ? 'venue-delete' : 'venue-edit';
        abort_unless($request->user()->hasPermission($needed), 403, "Anda tidak memiliki izin [{$needed}].");

        $venues = Venue::whereIn('id', $validated['ids'])->get();
        $count = $venues->count();

        if ($count === 0) {
            return back()->with('error', 'Tidak ada venue yang dipilih.');
        }

        switch ($validated['action']) {
            case 'activate':
                Venue::whereIn('id', $validated['ids'])->update(['is_active' => true]);

                return back()->with('success', "{$count} venue berhasil diaktifkan.");

            case 'deactivate':
                Venue::whereIn('id', $validated['ids'])->update(['is_active' => false]);

                return back()->with('success', "{$count} venue berhasil dinonaktifkan.");

            case 'delete':
                foreach ($venues as $v) {
                    $this->deleteVenueMedia($v);
                    $v->delete();
                }

                return back()->with('success', "{$count} venue berhasil dihapus.");
        }

        return back();
    }

    /** Hapus foto cover dan seluruh foto galeri hasil unggahan dari disk (aset bawaan di folder public dibiarkan). */
    private function deleteVenueMedia(Venue $venue): void
    {
        if ($venue->image && str_starts_with($venue->image, 'venues/')) {
            $this->imageOptimizer->delete($venue->image);
        }

        foreach ($venue->photos as $photo) {
            if ($photo->isUploaded()) {
                $this->imageOptimizer->delete($photo->path);
            }
        }
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        $name = $venue->name;
        $this->deleteVenueMedia($venue);
        $venue->delete();

        return back()->with('success', "Venue {$name} berhasil dihapus.");
    }

    /**
     * Mengekstrak titik koordinat (latitude, longitude) dari link Google Maps atau string koordinat.
     */
    public function resolveLocation(Request $request): JsonResponse
    {
        $input = trim((string) $request->input('url', ''));
        if (! $input) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masukkan link Google Maps atau koordinat.',
            ], 422);
        }

        // Shortlink (maps.app.goo.gl) sering belum memuat koordinat: ikuti pengalihannya lebih dulu,
        // karena koordinat pada URL pendek itu sendiri (bila ada) bukan pin tempat.
        $isUrl = filter_var($input, FILTER_VALIDATE_URL) !== false;
        $isShortlink = $isUrl && preg_match('#^https://(maps\.app\.goo\.gl|goo\.gl|g\.co)/#i', $input) === 1;

        if (! $isShortlink && ($coords = GoogleMapsLocation::parse($input))) {
            return response()->json(['success' => true, 'lat' => $coords['lat'], 'lng' => $coords['lng']]);
        }

        if ($isUrl) {
            if (! GoogleMapsLocation::isAllowedUrl($input)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya link Google Maps (https) yang bisa dibaca. Salin link dari tombol Bagikan di Google Maps atau masukkan koordinat langsung.',
                ], 422);
            }

            if ($resolved = $this->followRedirects($input)) {
                return response()->json([
                    'success' => true,
                    'lat' => $resolved['coords']['lat'],
                    'lng' => $resolved['coords']['lng'],
                    'resolved_url' => $resolved['url'],
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Koordinat tidak ditemukan pada link tersebut. Pastikan link Google Maps valid atau salin angka koordinat langsung.',
        ], 404);
    }

    /**
     * Ikuti pengalihan shortlink sampai menemukan koordinat (maksimal 5 lompatan),
     * dan berhenti bila pengalihan keluar dari domain Google.
     *
     * @return array{coords: array{lat: float, lng: float}, url: string}|null
     */
    private function followRedirects(string $url): ?array
    {
        for ($hop = 0; $hop < 5; $hop++) {
            try {
                $response = Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36')
                    ->withoutRedirecting()
                    ->timeout(4)
                    ->get($url);
            } catch (\Throwable) {
                return null; // jaringan ke Google bermasalah
            }

            $location = $response->header('Location');
            if (! $location) {
                return ($coords = GoogleMapsLocation::parse($url)) ? ['coords' => $coords, 'url' => $url] : null;
            }

            $url = GoogleMapsLocation::absolute($location, $url);

            if ($coords = GoogleMapsLocation::parse($url)) {
                return ['coords' => $coords, 'url' => $url];
            }

            if (! GoogleMapsLocation::isAllowedUrl($url)) {
                return null;
            }
        }

        return null;
    }
}
