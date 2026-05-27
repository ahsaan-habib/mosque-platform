<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'user_id', 'blog_category_id', 'title', 'slug', 'excerpt',
        'content', 'featured_image_path', 'status', 'is_featured',
        'allow_comments', 'meta_description', 'reading_time_minutes',
        'rejection_reason', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured'    => 'boolean',
            'allow_comments' => 'boolean',
            'published_at'   => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->where('is_approved', true)->whereNull('parent_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    public function scopeForUser(Builder $query, int $userId): void
    {
        $query->where('user_id', $userId);
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image_path
            ? Storage::disk('public')->url($this->featured_image_path)
            : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'Draft',
            'pending'   => 'Pending Review',
            'published' => 'Published',
            'rejected'  => 'Rejected',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'slate',
            'pending'   => 'amber',
            'published' => 'emerald',
            'rejected'  => 'rose',
            default     => 'slate',
        };
    }

    public function getReadingTimeAttribute(): string
    {
        $mins = $this->reading_time_minutes ?: 1;
        return "{$mins} min read";
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Calculate reading time from content and persist it.
     */
    public static function calcReadingTime(string $html): int
    {
        $words = str_word_count(strip_tags($html));
        return (int) max(1, ceil($words / 200));
    }

    /**
     * Auto-generate an excerpt from content if not provided.
     */
    public static function autoExcerpt(string $html, int $words = 30): string
    {
        return Str::words(strip_tags($html), $words, '…');
    }

    /**
     * Generate a unique slug from title.
     */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-" . $i++;
        }

        return $slug;
    }
}
