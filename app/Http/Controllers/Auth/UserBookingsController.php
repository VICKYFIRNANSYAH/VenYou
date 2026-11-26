<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserBookingsController extends Controller
{
    /**
     * Tampilkan riwayat booking pengguna.
     */
    public function index(Request $request): View
    {
        Booking::syncCompleted();

        $query = Booking::query()
            ->where('user_id', $request->user()->id)
            ->with(['court.venue'])
            ->latest('id');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhereHas('court', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('court.venue', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }
}
