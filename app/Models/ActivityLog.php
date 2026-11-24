<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'actor_name',
        'action',
        'target',
        'tone',
        'icon',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat log aktivitas baru ke sistem.
     */
    public static function log(
        string $action,
        string $target,
        string $tone = 'brand',
        string $icon = 'check-circle',
        ?User $actor = null
    ): ?self {
        if (! Schema::hasTable('activity_logs')) {
            return null;
        }

        $user = $actor ?? auth()->user();
        $actorName = $user ? $user->name : 'Sistem / Gateway';

        return self::create([
            'user_id' => $user?->id,
            'actor_name' => $actorName,
            'action' => $action,
            'target' => $target,
            'tone' => $tone,
            'icon' => $icon,
            'ip_address' => request()->ip(),
        ]);
    }
}
