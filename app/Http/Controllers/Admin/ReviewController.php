<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\VenueReview;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;

/** Moderasi ulasan venue. */
class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviews) {}

    public function toggleVisibility(VenueReview $review): RedirectResponse
    {
        $visible = ! $review->is_visible;
        $this->reviews->setVisibility($review, $visible);

        ActivityLog::log(
            action: $visible ? 'menampilkan ulasan' : 'menyembunyikan ulasan',
            target: "Ulasan {$review->reviewer_name} di {$review->venue->name}",
            tone: $visible ? 'brand' : 'warning',
            icon: $visible ? 'eye' : 'eye-off'
        );

        return back()->with('success', $visible ? 'Ulasan kembali ditampilkan.' : 'Ulasan disembunyikan dari publik.');
    }

    public function destroy(VenueReview $review): RedirectResponse
    {
        $target = "Ulasan {$review->reviewer_name} di {$review->venue->name}";
        $this->reviews->delete($review);

        ActivityLog::log(action: 'menghapus ulasan', target: $target, tone: 'danger', icon: 'trash');

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
