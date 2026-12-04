<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\VenueReview;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Moderasi ulasan venue. */
class ReviewController extends Controller
{
    public function __construct(protected ReviewService $reviews) {}

    public function index(Request $request): View
    {
        $query = VenueReview::query()->with(['venue', 'user'])->latest();

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->input('rating'));
        }

        if ($request->input('status') === 'hidden') {
            $query->where('is_visible', false);
        } elseif ($request->input('status') === 'visible') {
            $query->where('is_visible', true);
        }

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(fn ($q) => $q->where('reviewer_name', 'like', $term)
                ->orWhere('comment', 'like', $term)
                ->orWhereHas('venue', fn ($v) => $v->where('name', 'like', $term)));
        }

        return view('admin.reviews.index', [
            'reviews' => $query->paginate(15)->withQueryString(),
            'totalCount' => VenueReview::count(),
            'hiddenCount' => VenueReview::where('is_visible', false)->count(),
            'average' => round((float) VenueReview::visible()->avg('rating'), 1),
        ]);
    }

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
