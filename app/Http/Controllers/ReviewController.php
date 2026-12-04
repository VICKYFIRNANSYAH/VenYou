<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Booking;
use App\Models\VenueReview;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;

/** Ulasan venue oleh pemain yang bookingnya sudah selesai. */
class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviews) {}

    public function store(ReviewRequest $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        $booking->loadMissing('court.venue');
        $this->reviews->create($booking, $request->user(), $request->validated());

        return $this->backToHistory()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }

    public function update(ReviewRequest $request, VenueReview $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $this->reviews->update($review, $request->validated());

        return $this->backToHistory()->with('success', 'Ulasan Anda berhasil diperbarui.');
    }

    public function destroy(VenueReview $review): RedirectResponse
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $this->reviews->delete($review);

        return $this->backToHistory()->with('success', 'Ulasan Anda telah dihapus.');
    }

    private function backToHistory(): RedirectResponse
    {
        return redirect()->route('profile.edit', ['tab' => 'pesanan']);
    }
}
