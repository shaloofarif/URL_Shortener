<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $fillable = [
        'original_url', 'code', 'expires_at', 'created_ip', 'created_ua',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    // Helper: is this short link expired?
    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    // Full short URL accessor
    public function getShortUrlAttribute(): string
    {
        return url('/' . $this->code);
    }
}
