<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Pengujian komprehensif alur End-to-End:
 * 1. Pemesanan (Pilih slot & Checkout)
 * 2. Pembayaran (Request Snap Token)
 * 3. Berhasil Bayar (Webhook Konfirmasi & E-Tiket QR)
 * 4. Scan QR Check-in di Panel Admin
 */
class BookingPaymentCheckinEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private const GATEWAY_URL = 'pay.vinsia.web.id/snap/v1/transactions';

    private const CLIENT_SECRET = 'SB-CLIENT-SECRET';

    private Venue $venue;

    private Court $court;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vinsiapay.base_url' => 'https://pay.vinsia.web.id',
            'vinsiapay.server_key' => 'SB-SERVER-KEY',
            'vinsiapay.client_key' => 'SB-CLIENT-KEY',
            'vinsiapay.client_secret' => self::CLIENT_SECRET,
        ]);

        $this->seed(VenueSeeder::class);
        $this->venue = Venue::where('slug', 'arena-futsal-pro-surabaya')->firstOrFail();
        $this->court = $this->venue->courts->first();

        $this->admin = User::factory()->create([
            'name' => 'Admin Pengelola',
            'email' => 'admin@venyou.test',
            'role' => 'admin',
        ]);
    }

    public function test_full_flow_pemesanan_pembayaran_berhasil_scan_qr(): void
    {
        $tomorrow = now()->addDay()->toDateString();
        $startHour = 19;
        $duration = 2;

        // =========================================================================
        // LANGKAH 1: PEMESANAN (Checkout & Buat Booking)
        // =========================================================================

        // 1a. User membuka halaman checkout
        $checkoutResponse = $this->get(route('booking.checkout', [
            'court_id' => $this->court->id,
            'date' => $tomorrow,
            'start_hour' => $startHour,
            'duration' => $duration,
        ]));
        $checkoutResponse->assertOk()
            ->assertSee($this->venue->name)
            ->assertSee($this->court->name);

        // 1b. User mengirim data pemesan
        $bookingData = [
            'court_id' => $this->court->id,
            'date' => $tomorrow,
            'start_hour' => $startHour,
            'duration' => $duration,
            'customer_name' => 'Budi Pratama',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'notes' => 'Tolong siapkan bola futsal ekstra',
            'agree' => true,
        ];

        $storeResponse = $this->post(route('booking.store'), $bookingData);
        $storeResponse->assertRedirect();

        // Verifikasi entri booking tersimpan di database
        $booking = Booking::where('customer_email', 'budi@example.com')->firstOrFail();
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertSame(19, $booking->startHour());
        $this->assertSame(21, $booking->endHour());
        $this->assertSame((int) ($this->court->price_per_hour * 2), (int) $booking->total_amount);

        // 1c. Buka halaman status booking (harus signed URL)
        $statusPageUrl = URL::signedRoute('booking.show', ['booking' => $booking->code]);
        $statusResponse = $this->get($statusPageUrl);
        $statusResponse->assertOk()
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Bayar Sekarang')
            ->assertDontSee('Pesanan terkonfirmasi');

        // =========================================================================
        // LANGKAH 2: PEMBAYARAN (Request Snap Token dari Gateway)
        // =========================================================================

        Http::fake([
            self::GATEWAY_URL => Http::response([
                'token' => 'SNAP-TOKEN-BUDI-12345',
                'redirect_url' => 'https://pay.vinsia.web.id/snap/checkout/SNAP-TOKEN-BUDI-12345',
            ], 201),
        ]);

        $paymentCreateUrl = URL::signedRoute('payment.create', ['booking' => $booking->code]);
        $paymentCreateResponse = $this->postJson($paymentCreateUrl);

        $paymentCreateResponse->assertOk()
            ->assertJson([
                'token' => 'SNAP-TOKEN-BUDI-12345',
                'client_key' => 'SB-CLIENT-KEY',
            ]);

        $orderId = $paymentCreateResponse->json('order_id');
        $this->assertNotEmpty($orderId);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'order_id' => $orderId,
            'snap_token' => 'SNAP-TOKEN-BUDI-12345',
            'status' => Payment::STATUS_PENDING,
        ]);

        // =========================================================================
        // LANGKAH 3: BERHASIL BAYAR (Webhook Notifikasi & Status Berubah)
        // =========================================================================

        $webhookPayload = [
            'event' => 'payment.updated',
            'order_id' => $orderId,
            'transaction_status' => 'settlement',
            'transaction_id' => 'TRX-VINSIA-9999',
            'payment_type' => 'bca_va',
            'gross_amount' => $booking->total_amount,
        ];

        $rawBody = json_encode($webhookPayload);
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp.'.'.$rawBody, self::CLIENT_SECRET);

        $headers = [
            'X-Vinsia-Pay-Timestamp' => (string) $timestamp,
            'X-Vinsia-Pay-Signature-V2' => $signature,
            'X-Vinsia-Pay-Delivery' => 'DELIVERY-SIM-001',
            'Content-Type' => 'application/json',
        ];

        $webhookResponse = $this->call(
            'POST',
            route('payment.webhook'),
            [],
            [],
            [],
            $this->transformHeadersToServerVars($headers),
            $rawBody
        );

        $webhookResponse->assertOk()->assertJson(['status' => 'ok']);

        // Pastikan status Booking dan Payment berubah menjadi lunas / terkonfirmasi
        $booking->refresh();
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $orderId,
            'status' => Payment::STATUS_PAID,
            'transaction_id' => 'TRX-VINSIA-9999',
        ]);

        // 3b. User membuka kembali halaman status (e-tiket aktif dengan QR Code)
        $confirmedResponse = $this->get($statusPageUrl);
        $confirmedResponse->assertOk()
            ->assertSee('Pesanan terkonfirmasi')
            ->assertSee('Pembayaran Lunas (Gateway)')
            ->assertSee('E-Tiket Masuk Venue')
            ->assertSee('create-qr-code/?size=160x160&data='.$booking->code, false);

        // =========================================================================
        // LANGKAH 4: SCAN QR CHECK-IN DI PANEL ADMIN
        // =========================================================================

        // 4a. Guest dilarang scan QR
        $this->postJson(route('admin.bookings.scan'), ['code' => $booking->code])
            ->assertUnauthorized();

        // 4b. Admin login dan melakukan scan tiket QR dengan auto check-in
        $this->actingAs($this->admin);

        $scanResponse = $this->postJson(route('admin.bookings.scan'), [
            'code' => $booking->code,
            'auto_checkin' => true,
        ]);

        $scanResponse->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'checked',
            ])
            ->assertSee('Check-in BERHASIL');

        // Status di database terverifikasi berubah menjadi checked
        $booking->refresh();
        $this->assertSame(Booking::STATUS_CHECKED, $booking->status);

        // 4c. Jika tiket yang sama di-scan lagi (tiket ganda / re-scan)
        $rescanResponse = $this->postJson(route('admin.bookings.scan'), [
            'code' => $booking->code,
            'auto_checkin' => true,
        ]);

        $rescanResponse->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'already_checked',
                'can_checkin' => false,
            ])
            ->assertSee('SUDAH CHECK-IN sebelumnya');

        // 4d. Halaman tiket customer menampilkan status "Sudah Check-in di Venue"
        $checkedPageResponse = $this->get($statusPageUrl);
        $checkedPageResponse->assertOk()
            ->assertSee('Sudah Check-in di Venue');
    }
}
