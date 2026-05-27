<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'title',
        'title_fi',
        'title_en',
        'caption',
        'caption_fi',
        'caption_en',
        'image_url',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $appends = ['resolved_image_url'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('created_at');
    }

    public function getResolvedImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
            return Storage::disk('public')->url($this->image_path);
        }

        return $this->image_url;
    }
}
