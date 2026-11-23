<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use App\Support\Demo\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(): View
    {
        $realVenues = Venue::with(['courts', 'photos', 'reviews'])->orderBy('name')->get();

        if ($realVenues->isNotEmpty()) {
            $venues = $realVenues->map(function (Venue $v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'slug' => $v->slug,
                    'sport' => $v->sport,
                    'sport_label' => $v->sport_label ?? ucfirst($v->sport),
                    'courts' => $v->courts->count(),
                    'courts_list' => $v->courts,
                    'city' => $v->city,
                    'area' => $v->area,
                    'address' => $v->address,
                    'description' => $v->description,
                    'facilities' => $v->facilities ?? [],
                    'rules' => $v->rules ?? [],
                    'open_hour' => $v->open_hour,
                    'close_hour' => $v->close_hour,
                    'open_hours_label' => $v->open_hours_label,
                    'price' => $v->courts->min('price_per_hour') ?? 0,
                    'occupancy' => $v->is_active ? 75 : 0,
                    'status' => $v->is_active ? 'active' : 'maintenance',
                    'is_active' => $v->is_active,
                    'image' => $v->image,
                    'rating' => $v->rating,
                    'reviews_count' => $v->reviews_count ?? 0,
                    'gmaps_url' => $v->gmaps_url,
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
                        'description' => 'Venue olahraga fasilitas lengkap.',
                        'facilities' => ['Toilet', 'Parkir', 'WiFi'],
                        'rules' => ['Gunakan sepatu olahraga'],
                        'open_hour' => 8,
                        'close_hour' => 22,
                        'open_hours_label' => '08:00 - 22:00',
                        'courts_list' => [],
                    ], $v);
                })->all();
            });
        }

        $cities = collect($venues)->pluck('city')->filter()->unique()->values()->all();

        return view('admin.venues.index', [
            'venues' => $venues,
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
            'open_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'close_hour' => ['required', 'integer', 'min:1', 'max:24'],
            'description' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $facilitiesArray = ! empty($validated['facilities'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['facilities']))))
            : ['Toilet', 'Parkir'];

        $rulesArray = ! empty($validated['rules'])
            ? array_values(array_filter(array_map('trim', explode("\n", $validated['rules']))))
            : ['Gunakan sepatu olahraga yang sesuai', 'Dilarang merokok di area lapangan'];

        $slug = Str::slug($validated['name']);
        if (Venue::where('slug', $slug)->exists()) {
            $slug .= '-'.uniqid();
        }

        $venue = Venue::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'sport' => $validated['sport'],
            'city' => $validated['city'],
            'area' => $validated['area'],
            'address' => $validated['address'],
            'open_hour' => $validated['open_hour'],
            'close_hour' => $validated['close_hour'],
            'description' => $validated['description'] ?? 'Venue olahraga berkualitas dengan fasilitas lengkap.',
            'facilities' => $facilitiesArray,
            'rules' => $rulesArray,
            'image' => 'images/venue-'.$validated['sport'].'.jpg',
            'is_active' => (bool) $validated['is_active'],
            'rating' => 4.8,
            'reviews_count' => 0,
        ]);

        // Buat 1 lapangan default untuk venue baru
        Court::create([
            'venue_id' => $venue->id,
            'name' => 'Lapangan 1',
            'surface' => 'Vinyl',
            'size' => 'Standar',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);

        return back()->with('success', "Venue {$venue->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sport' => ['required', 'string', 'in:'.implode(',', array_keys(Venue::SPORTS))],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'open_hour' => ['required', 'integer', 'min:0', 'max:23'],
            'close_hour' => ['required', 'integer', 'min:1', 'max:24'],
            'description' => ['nullable', 'string', 'max:2000'],
            'facilities' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $facilitiesArray = ! empty($validated['facilities'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['facilities']))))
            : [];

        $rulesArray = ! empty($validated['rules'])
            ? array_values(array_filter(array_map('trim', explode("\n", $validated['rules']))))
            : [];

        $venue->update([
            'name' => $validated['name'],
            'sport' => $validated['sport'],
            'city' => $validated['city'],
            'area' => $validated['area'],
            'address' => $validated['address'],
            'open_hour' => $validated['open_hour'],
            'close_hour' => $validated['close_hour'],
            'description' => $validated['description'],
            'facilities' => $facilitiesArray,
            'rules' => $rulesArray,
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', "Pengaturan venue {$venue->name} berhasil diperbarui.");
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        $name = $venue->name;
        $venue->delete();

        return back()->with('success', "Venue {$name} berhasil dihapus.");
    }
}
