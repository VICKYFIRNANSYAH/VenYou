<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(): View
    {
        $realVenues = Venue::with('courts')->orderBy('name')->get();

        if ($realVenues->isNotEmpty()) {
            $venues = $realVenues->map(function (Venue $v) {
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'slug' => $v->slug,
                    'sport' => $v->sport_label ?? ucfirst($v->sport),
                    'courts' => $v->courts->count(),
                    'area' => $v->area.', '.$v->city,
                    'price' => $v->courts->min('price_per_hour') ?? 0,
                    'occupancy' => $v->is_active ? 75 : 0,
                    'status' => $v->is_active ? 'active' : 'maintenance',
                    'image' => $v->image,
                    'rating' => $v->rating,
                ];
            })->all();
        } else {
            $venues = DemoData::preview(fn () => DemoData::venues());
        }

        return view('admin.venues.index', [
            'venues' => $venues,
        ]);
    }
}
