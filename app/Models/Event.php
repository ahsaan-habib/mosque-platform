<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'title',
        'title_fi',
        'title_en',
        'summary',
        'summary_fi',
        'summary_en',
        'content',
        'content_fi',
        'content_en',
        'attachment_path',
        'attachment_name',
        'location',
        'location_fi',
        'location_en',
        'starts_at',
        'ends_at',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('is_active', true)->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    public function getResolvedAttachmentUrlAttribute(): ?string
    {
        return $this->attachment_path ? Storage::disk('public')->url($this->attachment_path) : null;
    }
}
