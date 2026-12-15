<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueReview;
use App\Services\ReviewService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VenueReviewTest extends TestCase
{
    use RefreshDatabase;

    private Venue $venue;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(VenueSeeder::class);
        $this->venue = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail();
        VenueReview::query()->delete();
        $this->venue->forceFill(['rating' => 0, 'reviews_count' => 0])->save();
    }

    private function booking(User $user, string $status = Booking::STATUS_COMPLETED, array $overrides = []): Booking
    {
        $court = $this->venue->courts()->first();

        return Booking::create(array_merge([
            'code' => 'VY'.strtoupper(substr(md5(uniqid('', true)), 0, 8)),
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'customer_email' => $user->email,
            'booking_date' => now()->subDays(2)->toDateString(),
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'total_amount' => 100000,
            'status' => $status,
        ], $overrides));
    }

    private function payload(array $o = []): array
    {
        return array_merge(['rating' => 5, 'comment' => 'Lapangan bersih dan pelayanan ramah sekali.'], $o);
    }

    public function test_guest_cannot_post_review(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);

        $this->post(route('reviews.store', $booking->code), $this->payload())->assertRedirect(route('login'));
        $this->assertSame(0, VenueReview::count());
    }

    public function test_user_can_review_completed_booking_and_stats_update(): void
    {
        $user = User::factory()->create(['name' => 'Andi Pratama']);
        $booking = $this->booking($user);

        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['rating' => 4]))
            ->assertRedirect(route('profile.edit', ['tab' => 'pesanan']))
            ->assertSessionHas('success');

        $review = VenueReview::firstOrFail();
        $this->assertSame($booking->id, $review->booking_id);
        $this->assertSame('Andi Pratama', $review->reviewer_name);

        $this->venue->refresh();
        $this->assertSame(1, $this->venue->reviews_count);
        $this->assertEqualsWithDelta(4.0, $this->venue->rating, 0.01);
    }

    public function test_checked_booking_past_end_time_counts_as_completed(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user, Booking::STATUS_CHECKED);

        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload())->assertSessionHasNoErrors();
        $this->assertSame(1, VenueReview::count());
    }

    public function test_unfinished_bookings_cannot_be_reviewed(): void
    {
        $user = User::factory()->create();

        foreach ([Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED, Booking::STATUS_CANCELLED, Booking::STATUS_NOSHOW] as $status) {
            $booking = $this->booking($user, $status, ['expires_at' => now()->addHour()]);
            $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload())->assertSessionHasErrors('comment');
        }

        // Checked tapi jam main belum berakhir
        $future = $this->booking($user, Booking::STATUS_CHECKED, ['booking_date' => now()->addDay()->toDateString()]);
        $this->actingAs($user)->post(route('reviews.store', $future->code), $this->payload())->assertSessionHasErrors('comment');

        $this->assertSame(0, VenueReview::count());
    }

    public function test_user_cannot_review_someone_elses_booking(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $booking = $this->booking($owner);

        $this->actingAs($other)->post(route('reviews.store', $booking->code), $this->payload())->assertNotFound();
        $this->assertSame(0, VenueReview::count());
    }

    public function test_one_review_per_booking(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);

        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload());
        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['rating' => 1]))->assertSessionHasErrors('comment');

        $this->assertSame(1, VenueReview::count());
    }

    public function test_validation_rules(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);

        $this->actingAs($user)->post(route('reviews.store', $booking->code), ['rating' => 6, 'comment' => 'pendek'])
            ->assertSessionHasErrors(['rating', 'comment']);
        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['rating' => null]))
            ->assertSessionHasErrors('rating');
        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['comment' => str_repeat('a', 1001)]))
            ->assertSessionHasErrors('comment');

        $this->assertSame(0, VenueReview::count());
    }

    public function test_comment_html_is_stripped(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);

        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['comment' => '<script>alert(1)</script>Lapangan sangat nyaman']));

        $this->assertStringNotContainsString('<script>', VenueReview::firstOrFail()->comment);
    }

    public function test_owner_can_update_and_delete_but_others_cannot(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $booking = $this->booking($user);
        $this->actingAs($user)->post(route('reviews.store', $booking->code), $this->payload(['rating' => 5]));
        $review = VenueReview::firstOrFail();

        $this->actingAs($other)->put(route('reviews.update', $review), $this->payload(['rating' => 1]))->assertForbidden();
        $this->actingAs($other)->delete(route('reviews.destroy', $review))->assertForbidden();

        $this->actingAs($user)->put(route('reviews.update', $review), $this->payload(['rating' => 2]))->assertSessionHas('success');
        $this->assertSame(2, $review->fresh()->rating);
        $this->assertEqualsWithDelta(2.0, $this->venue->fresh()->rating, 0.01);

        $this->actingAs($user)->delete(route('reviews.destroy', $review))->assertSessionHas('success');
        $this->assertSame(0, VenueReview::count());
        $this->assertSame(0, $this->venue->fresh()->reviews_count);
        $this->assertEqualsWithDelta(0.0, $this->venue->fresh()->rating, 0.01);
    }

    public function test_rating_is_average_of_visible_reviews(): void
    {
        foreach ([5, 4, 4] as $rating) {
            $u = User::factory()->create();
            $this->actingAs($u)->post(route('reviews.store', $this->booking($u)->code), $this->payload(['rating' => $rating]));
        }

        $this->venue->refresh();
        $this->assertSame(3, $this->venue->reviews_count);
        $this->assertEqualsWithDelta(4.3, $this->venue->rating, 0.01);
    }

    public function test_history_tab_shows_review_button_only_for_completed_bookings(): void
    {
        $user = User::factory()->create();
        $this->booking($user);
        $this->booking($user, Booking::STATUS_CONFIRMED, ['booking_date' => now()->addDay()->toDateString()]);

        $html = $this->actingAs($user)->get(route('profile.edit', ['tab' => 'pesanan']))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'Beri Ulasan'));
    }

    public function test_venue_page_shows_visible_reviews_only(): void
    {
        VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'Tampil Satu', 'rating' => 5, 'comment' => 'Ulasan yang tampil publik.']);
        VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'Tersembunyi Dua', 'rating' => 1, 'comment' => 'Ulasan disembunyikan.', 'is_visible' => false]);

        $this->get(route('venues.show', $this->venue->slug))
            ->assertOk()
            ->assertSee('Tampil Satu')
            ->assertDontSee('Tersembunyi Dua');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    public function test_admin_can_hide_show_and_delete_review_with_stats_recomputed(): void
    {
        $admin = $this->admin();
        $a = VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'A', 'rating' => 5, 'comment' => 'Sangat bagus sekali.']);
        VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'B', 'rating' => 1, 'comment' => 'Kurang memuaskan sama sekali.']);
        app(ReviewService::class)->refreshVenueStats($this->venue);
        $this->assertEqualsWithDelta(3.0, $this->venue->fresh()->rating, 0.01);

        $b = VenueReview::where('reviewer_name', 'B')->first();
        $this->actingAs($admin)->patch(route('admin.reviews.visibility', $b))->assertSessionHas('success');
        $this->assertFalse($b->fresh()->is_visible);
        $this->assertEqualsWithDelta(5.0, $this->venue->fresh()->rating, 0.01);
        $this->assertSame(1, $this->venue->fresh()->reviews_count);

        $this->actingAs($admin)->patch(route('admin.reviews.visibility', $b));
        $this->assertSame(2, $this->venue->fresh()->reviews_count);

        $this->actingAs($admin)->delete(route('admin.reviews.destroy', $a))->assertSessionHas('success');
        $this->assertSame(1, $this->venue->fresh()->reviews_count);
    }

    public function test_admin_venue_page_still_lists_hidden_reviews(): void
    {
        VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'Ulasan Tersembunyi', 'rating' => 2, 'comment' => 'Disembunyikan oleh admin.', 'is_visible' => false]);

        $this->actingAs($this->admin())->get(route('admin.venues.index'))->assertOk()->assertSee('Disembunyikan oleh admin.');
        $this->get(route('venues.show', $this->venue->slug))->assertOk()->assertDontSee('Disembunyikan oleh admin.');
    }

    public function test_review_moderation_is_blocked_for_customers(): void
    {
        $review = VenueReview::create(['venue_id' => $this->venue->id, 'reviewer_name' => 'Budi Review', 'rating' => 4, 'comment' => 'Cukup baik dan nyaman.']);

        $customer = User::factory()->create();
        $this->actingAs($customer)->patch(route('admin.reviews.visibility', $review))->assertForbidden();
        $this->actingAs($customer)->delete(route('admin.reviews.destroy', $review))->assertForbidden();
    }
}
