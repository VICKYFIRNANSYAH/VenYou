<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueReview;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewService
{
    /** Booking boleh diulas bila milik pengguna, sudah selesai dimainkan, dan belum punya ulasan. */
    public function reviewBlockReason(Booking $booking, User $user): ?string
    {
        if ($booking->user_id !== $user->id) {
            return 'Booking ini bukan milik Anda.';
        }

        if ($booking->displayStatus() !== Booking::STATUS_COMPLETED) {
            return 'Ulasan hanya dapat diberikan setelah booking selesai dimainkan.';
        }

        if ($booking->review()->exists()) {
            return 'Booking ini sudah Anda ulas. Silakan ubah ulasan yang ada.';
        }

        return null;
    }

    /**
     * @param  array{rating: int, comment: string}  $data
     */
    public function create(Booking $booking, User $user, array $data): VenueReview
    {
        $reason = $this->reviewBlockReason($booking, $user);
        if ($reason !== null) {
            throw ValidationException::withMessages(['comment' => $reason]);
        }

        $venue = $booking->court?->venue;
        if (! $venue) {
            throw ValidationException::withMessages(['comment' => 'Venue untuk booking ini tidak ditemukan.']);
        }

        return DB::transaction(function () use ($booking, $user, $venue, $data) {
            $review = VenueReview::create([
                'venue_id' => $venue->id,
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'reviewer_name' => $user->name,
                'rating' => $data['rating'],
                'comment' => trim($data['comment']),
                'is_visible' => true,
            ]);

            $this->refreshVenueStats($venue);

            return $review;
        });
    }

    /**
     * @param  array{rating: int, comment: string}  $data
     */
    public function update(VenueReview $review, array $data): VenueReview
    {
        return DB::transaction(function () use ($review, $data) {
            $review->update(['rating' => $data['rating'], 'comment' => trim($data['comment'])]);
            $this->refreshVenueStats($review->venue);

            return $review;
        });
    }

    public function delete(VenueReview $review): void
    {
        DB::transaction(function () use ($review) {
            $venue = $review->venue;
            $review->delete();
            $this->refreshVenueStats($venue);
        });
    }

    public function setVisibility(VenueReview $review, bool $visible): void
    {
        DB::transaction(function () use ($review, $visible) {
            $review->update(['is_visible' => $visible]);
            $this->refreshVenueStats($review->venue);
        });
    }

    /** Hitung ulang rating rata-rata dan jumlah ulasan venue dari ulasan yang tampil. */
    public function refreshVenueStats(Venue $venue): void
    {
        $stats = VenueReview::query()
            ->where('venue_id', $venue->id)
            ->visible()
            ->selectRaw('count(*) as total, avg(rating) as average')
            ->first();

        $venue->forceFill([
            'reviews_count' => (int) ($stats->total ?? 0),
            'rating' => round((float) ($stats->average ?? 0), 1),
        ])->save();
    }
}
