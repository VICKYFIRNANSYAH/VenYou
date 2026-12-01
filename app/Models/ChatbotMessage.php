<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Riwayat percakapan asisten chatbot per pengguna (disimpan 30 hari untuk audit).
 */
class ChatbotMessage extends Model
{
    public const ROLE_USER = 'user';

    public const ROLE_ASSISTANT = 'assistant';

    public const ROLE_TOOL = 'tool';

    protected $fillable = [
        'user_id',
        'role',
        'content',
        'tool_name',
        'tool_calls',
        'metadata',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'tool_calls' => 'array',
            'metadata' => 'array',
            'archived_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereNull('archived_at')
            ->whereIn('role', [self::ROLE_USER, self::ROLE_ASSISTANT]);
    }
}
