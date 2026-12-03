<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil terpadu customer (informasi akun & riwayat booking).
     */
    public function edit(Request $request): View
    {
        Booking::syncCompleted();

        $user = $request->user();
        $activeTab = $request->query('tab', 'profil');

        // Query riwayat booking customer
        $query = Booking::query()
            ->where('user_id', $user->id)
            ->with(['court.venue', 'review'])
            ->latest('id');

        // Pencarian booking
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhereHas('court', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('court.venue', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter status booking
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $bookings = $query->paginate(10)->withQueryString();

        // Statistik booking customer
        $stats = [
            'totalBookings' => Booking::query()->where('user_id', $user->id)->count(),
            'upcomingBookings' => Booking::query()
                ->where('user_id', $user->id)
                ->whereIn('status', ['confirmed', 'checked'])
                ->where('booking_date', '>=', now()->toDateString())
                ->count(),
            'pendingPayments' => Booking::query()
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->count(),
            'completedBookings' => Booking::query()
                ->where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
        ];

        $userName = $user->name ?? '';
        $initials = $userName
            ? collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('')
            : 'U';

        return view('profile.edit', [
            'user' => $user,
            'bookings' => $bookings,
            'stats' => $stats,
            'initials' => $initials,
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * Update profil pengguna.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        // Jangan ubah password jika field password baru dikosongkan
        if (empty($data['password'])) {
            unset($data['password']);
        }
        unset($data['current_password']);

        // Handle hapus avatar jika diminta
        if ($request->boolean('remove_avatar') && $user->avatar) {
            if (! str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = null;
            $data['avatar'] = null;
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user->fill($data);
        $user->save();

        return redirect()->route('profile.edit', ['tab' => 'profil'])->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(): RedirectResponse
    {
        return back()->with('error', 'Fitur hapus akun belum tersedia.');
    }
}
