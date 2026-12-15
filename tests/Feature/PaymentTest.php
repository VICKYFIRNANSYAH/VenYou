<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\Venue;
use App\Services\BookingService;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Integrasi VINSIA PAY (gateway Snap gaya Midtrans). Semua panggilan HTTP ke gateway dipalsukan (Http::fake).
 */
class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private const GATEWAY = 'pay.vinsia.web.id/snap/v1/transactions';

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vinsiapay.base_url' => 'https://pay.vinsia.web.id',
            'vinsiapay.server_key' => 'SB-SERVER-KEY',
            'vinsiapay.client_key' => 'SB-CLIENT-KEY',
            'vinsiapay.client_secret' => 'SB-CLIENT-SECRET',
        ]);

        $this->seed(VenueSeeder::class);
        $court = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->first()->courts->first();

        $this->booking = app(BookingService::class)->createBooking(
            $court,
            now()->addDay(),
            19,
            2,
            ['name' => 'Andi Pratama', 'phone' => '081234567890', 'email' => 'andi@example.test'],
        );
    }

    private function createUrl(): string
    {
        return URL::signedRoute('payment.create', ['booking' => $this->booking->code]);
    }

    public function test_transaction_is_created_with_basic_auth_and_returns_snap_token(): void
    {
        Http::fake([self::GATEWAY => Http::response(['token' => 'SNAP-TOKEN-1', 'redirect_url' => 'https://pay.vinsia.web.id/snap/checkout/SNAP-TOKEN-1'], 201)]);

        $this->postJson($this->createUrl())
            ->assertOk()
            ->assertJson(['token' => 'SNAP-TOKEN-1', 'client_key' => 'SB-CLIENT-KEY']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://pay.vinsia.web.id/snap/v1/transactions'
                // Gateway menuntut Basic Auth (Server Key sebagai username, password kosong) — bukan Bearer.
                && $request->hasHeader('Authorization', 'Basic '.base64_encode('SB-SERVER-KEY:'))
                && $request['transaction_details']['gross_amount'] === 180000
                && $request['customer_details']['email'] === 'andi@example.test';
        });

        $this->assertDatabaseHas('payments', ['booking_id' => $this->booking->id, 'snap_token' => 'SNAP-TOKEN-1', 'status' => 'pending', 'amount' => 180000]);
    }

    public function test_bearer_authorization_is_never_sent(): void
    {
        Http::fake([self::GATEWAY => Http::response(['token' => 'T'], 201)]);

        $this->postJson($this->createUrl())->assertOk();

        Http::assertSent(fn (Request $request) => ! str_starts_with($request->header('Authorization')[0] ?? '', 'Bearer'));
    }

    public function test_existing_pending_payment_is_reused_without_calling_the_gateway_again(): void
    {
        Http::fake([self::GATEWAY => Http::response(['token' => 'SNAP-TOKEN-1'], 201)]);

        $this->postJson($this->createUrl())->assertOk();
        $this->postJson($this->createUrl())->assertOk()->assertJson(['token' => 'SNAP-TOKEN-1']);

        Http::assertSentCount(1);
        $this->assertSame(1, Payment::count());
    }

    public function test_rejected_credentials_return_a_friendly_error_without_leaking_secrets(): void
    {
        Http::fake([self::GATEWAY => Http::response(['message' => 'Unauthorized client application.'], 401)]);

        $response = $this->postJson($this->createUrl())->assertStatus(502)->assertJsonStructure(['message']);

        $this->assertStringNotContainsString('SB-SERVER-KEY', $response->getContent());
        $this->assertSame(0, Payment::count());
    }

    public function test_missing_configuration_returns_503_instead_of_a_server_error(): void
    {
        config(['vinsiapay.server_key' => null, 'vinsiapay.client_key' => null]);
        Http::fake();

        $this->postJson($this->createUrl())
            ->assertStatus(503)
            ->assertJsonPath('message', 'Pembayaran online belum dikonfigurasi. Hubungi pengelola.');

        Http::assertNothingSent();
    }

    public function test_expired_or_non_pending_bookings_cannot_start_payment(): void
    {
        Http::fake();

        $this->booking->update(['expires_at' => now()->subMinute()]);
        $this->postJson($this->createUrl())->assertStatus(422);

        $this->booking->update(['expires_at' => now()->addMinutes(10), 'status' => Booking::STATUS_CANCELLED]);
        $this->postJson($this->createUrl())->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_payment_endpoint_requires_a_signed_url(): void
    {
        $this->postJson('/payment/'.$this->booking->code.'/create')->assertForbidden();
    }

    /** @return array<string, mixed> */
    private function webhookPayload(string $status = 'settlement'): array
    {
        return [
            'event' => 'payment.updated',
            'order_id' => 'VY-ORDER-1',
            'transaction_id' => 'VPAY-TX-1',
            'transaction_status' => $status,
            'status_code' => '200',
            'gross_amount' => '180000.00',
            'payment_type' => 'bca_va',
        ];
    }

    private function pendingPayment(): Payment
    {
        return Payment::create([
            'booking_id' => $this->booking->id,
            'order_id' => 'VY-ORDER-1',
            'snap_token' => 'T',
            'amount' => 180000,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    /**
     * Kirim webhook seperti VINSIA Pay: JSON mentah + header bertanda tangan.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $headers
     */
    private function sendWebhook(array $payload, array $headers = [], ?string $secret = 'SB-CLIENT-SECRET', ?int $timestamp = null)
    {
        $body = json_encode($payload);
        $timestamp ??= time();

        $defaults = [
            'X-Vinsia-Pay-Timestamp' => (string) $timestamp,
            'X-Vinsia-Pay-Signature-V2' => hash_hmac('sha256', $timestamp.'.'.$body, (string) $secret),
            'X-Vinsia-Pay-Delivery' => 'DELIVERY-'.uniqid(),
            'Content-Type' => 'application/json',
        ];

        return $this->call('POST', '/payment/webhook', [], [], [], $this->transformHeadersToServerVars(array_merge($defaults, $headers)), $body);
    }

    public function test_webhook_with_valid_v2_signature_confirms_the_booking(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload())->assertOk();

        $this->assertSame('confirmed', $this->booking->fresh()->status);
        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'paid', 'payment_type' => 'bca_va']);
    }

    public function test_webhook_signed_with_the_server_key_instead_of_client_secret_is_rejected(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload(), [], 'SB-SERVER-KEY')->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_with_tampered_body_is_rejected(): void
    {
        $this->pendingPayment();
        $payload = $this->webhookPayload();
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp.'.'.json_encode($payload), 'SB-CLIENT-SECRET');

        $payload['transaction_status'] = 'settlement';
        $payload['gross_amount'] = '1.00'; // isi diubah setelah ditandatangani

        $this->sendWebhook($payload, ['X-Vinsia-Pay-Signature-V2' => $signature], 'SB-CLIENT-SECRET', $timestamp)->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_with_stale_timestamp_is_rejected_to_prevent_replay(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload(), [], 'SB-CLIENT-SECRET', time() - 600)->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_with_only_the_legacy_body_signature_is_rejected_because_it_can_be_replayed(): void
    {
        $this->pendingPayment();
        $body = json_encode($this->webhookPayload());

        $this->call('POST', '/payment/webhook', [], [], [], $this->transformHeadersToServerVars([
            'X-Vinsia-Pay-Signature' => hash_hmac('sha256', $body, 'SB-CLIENT-SECRET'),
            'Content-Type' => 'application/json',
        ]), $body)->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_with_only_a_static_midtrans_style_signature_key_is_rejected(): void
    {
        $this->pendingPayment();
        $payload = $this->webhookPayload();
        $payload['signature_key'] = hash('sha512', 'VY-ORDER-1'.'200'.'180000.00'.'SB-SERVER-KEY');

        $this->postJson('/payment/webhook', $payload)->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_with_v2_signature_but_missing_timestamp_is_rejected(): void
    {
        $this->pendingPayment();
        $body = json_encode($this->webhookPayload());

        $this->call('POST', '/payment/webhook', [], [], [], $this->transformHeadersToServerVars([
            'X-Vinsia-Pay-Signature-V2' => hash_hmac('sha256', '.'.$body, 'SB-CLIENT-SECRET'),
            'Content-Type' => 'application/json',
        ]), $body)->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_webhook_without_signature_headers_or_without_client_secret_is_rejected(): void
    {
        $this->pendingPayment();

        $this->postJson('/payment/webhook', $this->webhookPayload())->assertForbidden();

        config(['vinsiapay.client_secret' => null]);
        $this->sendWebhook($this->webhookPayload(), [], '')->assertForbidden();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_duplicate_delivery_is_acknowledged_without_reprocessing(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload(), ['X-Vinsia-Pay-Delivery' => 'SAME-ID'])->assertOk()->assertJson(['status' => 'ok']);
        Booking::whereKey($this->booking->id)->update(['status' => Booking::STATUS_PENDING]); // simulasikan perubahan di antara dua kiriman

        $this->sendWebhook($this->webhookPayload(), ['X-Vinsia-Pay-Delivery' => 'SAME-ID'])->assertOk()->assertJson(['status' => 'duplicate']);

        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_pending_status_and_other_events_do_not_confirm_the_booking(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload('pending'))->assertOk();
        $this->assertSame('pending', $this->booking->fresh()->status);

        $this->sendWebhook(['event' => 'payment.unknown'] + $this->webhookPayload())->assertOk();
        $this->assertSame('pending', $this->booking->fresh()->status);
    }

    public function test_capture_with_fraud_deny_is_not_paid_and_does_not_confirm_the_booking(): void
    {
        $this->pendingPayment();

        $this->sendWebhook(['fraud_status' => 'deny'] + $this->webhookPayload('capture'))->assertOk();

        $this->assertSame('pending', $this->booking->fresh()->status);
        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'failed']);
    }

    public function test_capture_with_fraud_challenge_is_not_confirmed_until_reviewed(): void
    {
        $this->pendingPayment();

        $this->sendWebhook(['fraud_status' => 'challenge'] + $this->webhookPayload('capture'))->assertOk();

        $this->assertSame('pending', $this->booking->fresh()->status);
        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'pending']);
    }

    public function test_capture_with_fraud_accept_confirms_the_booking(): void
    {
        $this->pendingPayment();

        $this->sendWebhook(['fraud_status' => 'accept'] + $this->webhookPayload('capture'))->assertOk();

        $this->assertSame('confirmed', $this->booking->fresh()->status);
    }

    public function test_late_fraud_deny_cannot_downgrade_an_already_paid_payment(): void
    {
        $this->pendingPayment();
        $this->sendWebhook($this->webhookPayload())->assertOk();

        $this->sendWebhook(['fraud_status' => 'deny'] + $this->webhookPayload('capture'))->assertOk();

        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'paid']);
        $this->assertSame('confirmed', $this->booking->fresh()->status);
    }

    public function test_unknown_order_still_returns_200_so_the_gateway_does_not_retry(): void
    {
        $payload = ['order_id' => 'TIDAK-ADA'] + $this->webhookPayload();

        $this->sendWebhook($payload)->assertOk();
    }

    public function test_status_endpoint_reconciles_and_confirms_booking_when_gateway_reports_settlement(): void
    {
        $this->pendingPayment();

        Http::fake([
            'pay.vinsia.web.id/v2/VY-ORDER-1/status' => Http::response([
                'order_id' => 'VY-ORDER-1',
                'transaction_status' => 'settlement',
                'transaction_id' => 'TX-RECONCILE-1',
                'payment_type' => 'qris',
            ], 200),
        ]);

        $statusUrl = URL::signedRoute('payment.status', ['booking' => $this->booking->code]);
        $response = $this->getJson($statusUrl);

        $response->assertOk()
            ->assertJson([
                'local' => 'paid',
                'booking_status' => 'confirmed',
            ]);

        $this->assertSame(Booking::STATUS_CONFIRMED, $this->booking->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => 'VY-ORDER-1',
            'status' => Payment::STATUS_PAID,
            'transaction_id' => 'TX-RECONCILE-1',
        ]);
    }

    public function test_late_payment_confirms_the_booking_when_the_slot_is_still_free(): void
    {
        $this->pendingPayment();
        $this->booking->update(['expires_at' => now()->subMinutes(5)]);

        $this->sendWebhook($this->webhookPayload())->assertOk();

        $this->assertSame('confirmed', $this->booking->fresh()->status);
    }

    public function test_late_payment_does_not_double_book_a_slot_taken_by_someone_else(): void
    {
        $this->pendingPayment();
        $this->booking->update(['expires_at' => now()->subMinutes(5)]);

        // Slot dilepas setelah kedaluwarsa, lalu orang lain memesannya dan terkonfirmasi.
        $court = Court::find($this->booking->court_id);
        $other = app(BookingService::class)->createBooking(
            $court,
            $this->booking->booking_date,
            $this->booking->startHour(),
            (int) $this->booking->duration_hours,
            ['name' => 'Budi', 'phone' => '081200000000', 'email' => 'budi@example.test'],
        );
        $other->update(['status' => Booking::STATUS_CONFIRMED]);

        $this->sendWebhook($this->webhookPayload())->assertOk();

        $this->assertSame('pending', $this->booking->fresh()->status);
        $this->assertSame('confirmed', $other->fresh()->status);
        $this->assertTrue((bool) (Payment::first()->payload['needs_refund'] ?? false));
    }

    public function test_payment_with_mismatched_amount_is_ignored(): void
    {
        $this->pendingPayment();

        $this->sendWebhook(['gross_amount' => '1000.00'] + $this->webhookPayload())->assertOk();

        $this->assertSame('pending', $this->booking->fresh()->status);
        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'pending']);
    }

    public function test_late_failed_notification_does_not_downgrade_a_paid_payment(): void
    {
        $this->pendingPayment();

        $this->sendWebhook($this->webhookPayload())->assertOk();
        $this->sendWebhook($this->webhookPayload('expire'))->assertOk();

        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'paid']);
        $this->assertSame('confirmed', $this->booking->fresh()->status);
    }

    public function test_refund_event_marks_payment_refunded_and_cancels_the_booking(): void
    {
        $this->pendingPayment();
        $this->sendWebhook($this->webhookPayload())->assertOk();

        $this->sendWebhook(['event' => 'payment.refunded'] + $this->webhookPayload('refund'))->assertOk();

        $this->assertDatabaseHas('payments', ['order_id' => 'VY-ORDER-1', 'status' => 'refunded']);
        $this->assertSame('cancelled', $this->booking->fresh()->status);
    }

    public function test_legacy_unauthenticated_api_webhook_is_gone(): void
    {
        $this->postJson('/api/webhooks/payment', ['order_id' => $this->booking->code, 'status' => 'settlement'])->assertNotFound();

        $this->assertSame('pending', $this->booking->fresh()->status);
    }
}
