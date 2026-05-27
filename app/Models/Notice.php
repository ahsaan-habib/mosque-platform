<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Notice extends Model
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
        'publish_date',
        'expires_at',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
            'expires_at' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query
            ->where('is_active', true)
            ->whereDate('publish_date', '<=', now()->toDateString())
            ->where(function (Builder $builder) {
                $builder->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            });
    }

    public function getResolvedAttachmentUrlAttribute(): ?string
    {
        return $this->attachment_path ? Storage::disk('public')->url($this->attachment_path) : null;
    }
}
