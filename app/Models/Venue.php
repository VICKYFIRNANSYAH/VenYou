<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Venue extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'address', 'contact_phone', 'description', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $venue) => $venue->slug ??= Str::slug($venue->name).'-'.Str::lower(Str::random(5)));
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }
}
