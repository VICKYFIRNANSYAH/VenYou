<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    public const TOPICS = [
        'booking' => 'Pemesanan & Jadwal',
        'payment' => 'Pembayaran & Tiket',
        'partnership' => 'Kemitraan Venue',
        'general' => 'Pertanyaan Umum',
    ];

    public const SHORT_TOPICS = [
        'booking' => 'Pemesanan',
        'payment' => 'Pembayaran',
        'partnership' => 'Kemitraan',
        'general' => 'Umum',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'topic',
        'message',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function getTopicLabelAttribute(): string
    {
        return self::TOPICS[$this->topic] ?? ucfirst((string) $this->topic);
    }

    public function getShortTopicLabelAttribute(): string
    {
        return self::SHORT_TOPICS[$this->topic] ?? ucfirst((string) $this->topic);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (empty($this->phone)) {
            return null;
        }

        $cleaned = preg_replace('/[^\d]/', '', (string) $this->phone);
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '62'.substr($cleaned, 1);
        } elseif (str_starts_with($cleaned, '8')) {
            $cleaned = '62'.$cleaned;
        }

        if (strlen($cleaned) < 9) {
            return null;
        }

        $text = rawurlencode("Halo {$this->name}, kami dari tim Customer Care VenYou ingin menindaklanjuti pesan Anda terkait [{$this->topic_label}].");

        return "https://wa.me/{$cleaned}?text={$text}";
    }

    public function markAsRead(): bool
    {
        return $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function markAsUnread(): bool
    {
        return $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }
}
