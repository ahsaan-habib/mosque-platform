<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushSubscription extends Model
{
    protected $fillable = [
        'user_id', 'endpoint', 'p256dh_key', 'auth_token', 'content_encoding',
        'prayer_filters', 'advance_minutes', 'failure_count', 'last_delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'prayer_filters'  => 'array',
            'advance_minutes' => 'integer',
            'failure_count' => 'integer',
            'last_delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
