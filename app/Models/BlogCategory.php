<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'color', 'icon', 'sort_order'];

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }

    public function publishedPosts(): HasMany
    {
        return $this->hasMany(BlogPost::class)->where('status', 'published');
    }

    /**
     * Generate a unique slug for a category name, appending -1, -2, … when collisions exist.
     * Pass $ignoreId when updating an existing record so its own slug is not treated as a conflict.
     */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public static function withPostCounts()
    {
        return static::withCount(['posts' => fn($q) => $q->where('status', 'published')])
            ->orderBy('sort_order')
            ->orderBy('name');
    }
}
