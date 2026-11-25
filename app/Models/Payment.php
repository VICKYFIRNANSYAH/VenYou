<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'booking_id', 'order_id', 'snap_token', 'redirect_url', 'amount',
        'status', 'payment_type', 'transaction_id', 'paid_at', 'payload',
    ];

    protected function casts(): array
    {
        return ['payload' => 'array', 'paid_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function channelLabel(): string
    {
        $payload = is_array($this->payload) ? $this->payload : (json_decode($this->payload ?? '', true) ?? []);

        // 1. Label eksplisit dari payload payment gateway
        $explicit = $payload['data']['payment_method_label']
            ?? $payload['payment_method_label']
            ?? null;

        if (! empty($explicit) && is_string($explicit)) {
            return $explicit;
        }

        // 2. Cek bank dari payload VA (Midtrans / Vinsia Pay)
        $bank = $payload['data']['va_numbers'][0]['bank']
            ?? $payload['va_numbers'][0]['bank']
            ?? $payload['data']['payment_channel']
            ?? $payload['data']['payment_details']['bank']
            ?? $payload['bank']
            ?? null;

        if (! empty($bank) && is_string($bank)) {
            return strtoupper($bank).' Virtual Account';
        }

        // 3. Mapping berdasarkan payment_type
        $type = strtolower((string) ($this->payment_type ?? $payload['payment_type'] ?? ''));

        return match ($type) {
            'bca_va' => 'BCA Virtual Account',
            'bni_va' => 'BNI Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'mandiri_va', 'echannel' => 'Mandiri Bill',
            'permata_va' => 'Permata Virtual Account',
            'cimb_va' => 'CIMB Virtual Account',
            'bank_transfer' => 'Virtual Account',
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'ovo' => 'OVO',
            'dana' => 'DANA',
            'cstore' => 'Convenience Store',
            'credit_card' => 'Kartu Kredit',
            default => ! empty($type) ? ucwords(str_replace(['_', '-'], ' ', $type)) : 'Payment Gateway',
        };
    }
}
