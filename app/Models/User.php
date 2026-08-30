<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'is_admin',
        'is_member',
        'password',
        'avatar_path',
        'phone',
        'bio',
        'timezone',
        'preferred_language',
        'notification_preferences',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'        => 'datetime',
            'is_admin'                 => 'boolean',
            'is_member'                => 'boolean',
            'password'                 => 'hashed',
            'notification_preferences' => 'array',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return Storage::disk('public')->url($this->avatar_path);
        }

        // Gravatar fallback
        $hash = md5(strtolower(trim($this->email)));
        return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=200";
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Default notification preferences structure.
     */
    public static function defaultNotificationPreferences(): array
    {
        return [
            'enabled'         => false,
            'advance_minutes' => (int) config('push.default_advance_minutes', 15),
            'prayers'         => [
                'fajr'    => true,
                'sunrise' => false,
                'dhuhr'   => true,
                'asr'     => true,
                'maghrib' => true,
                'isha'    => true,
            ],
        ];
    }

    public function getNotificationPrefsAttribute(): array
    {
        $defaults = self::defaultNotificationPreferences();
        $stored   = $this->notification_preferences ?? [];

        return array_replace_recursive($defaults, $stored);
    }
}
