<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'name', 'email', 'phone', 'rating', 'category',
        'message', 'locale', 'is_reviewed', 'admin_notes', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'rating'      => 'integer',
            'is_reviewed' => 'boolean',
        ];
    }

    public static array $categories = [
        'general'      => 'General',
        'prayer-times' => 'Prayer Times',
        'events'       => 'Events & Programs',
        'facilities'   => 'Facilities',
        'website'      => 'Website / App',
        'suggestion'   => 'Suggestion / Idea',
        'other'        => 'Other',
    ];

    public function scopeUnreviewed(Builder $query): void
    {
        $query->where('is_reviewed', false);
    }

    public function scopeReviewed(Builder $query): void
    {
        $query->where('is_reviewed', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::$categories[$this->category] ?? ucfirst($this->category);
    }

    public function getStarsAttribute(): string
    {
        if (! $this->rating) {
            return '—';
        }

        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
