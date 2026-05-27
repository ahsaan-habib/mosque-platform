<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'title',
        'title_fi',
        'title_en',
        'slug',
        'hero_title',
        'hero_title_fi',
        'hero_title_en',
        'hero_subtitle',
        'hero_subtitle_fi',
        'hero_subtitle_en',
        'excerpt',
        'excerpt_fi',
        'excerpt_en',
        'body',
        'body_fi',
        'body_en',
        'hero_image',
        'hero_image_path',
        'primary_cta_text',
        'primary_cta_text_fi',
        'primary_cta_text_en',
        'primary_cta_link',
        'secondary_cta_text',
        'secondary_cta_text_fi',
        'secondary_cta_text_en',
        'secondary_cta_link',
        'highlights',
        'highlights_fi',
        'highlights_en',
        'is_home',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => AsArrayObject::class,
            'highlights_fi' => AsArrayObject::class,
            'highlights_en' => AsArrayObject::class,
            'is_home' => 'boolean',
        ];
    }

    protected $appends = ['resolved_hero_image_url'];

    public function getResolvedHeroImageUrlAttribute(): ?string
    {
        if ($this->hero_image_path) {
            return Storage::disk('public')->url($this->hero_image_path);
        }

        return $this->hero_image;
    }

    public function getPublicUrlAttribute(): string
    {
        if ($this->is_home || $this->slug === 'home') {
            return route('home');
        }

        return route('pages.show', ['page' => $this->slug]);
    }
}
