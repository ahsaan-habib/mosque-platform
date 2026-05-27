<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerPosterTemplate extends Model
{
    protected $fillable = [
        'name',
        'title',
        'subtitle',
        'location_text',
        'date_text',
        'footer_text',
        'start_date',
        'end_date',
        'columns',
        'header_background_color',
        'header_text_color',
        'body_text_color',
        'accent_text_color',
        'border_color',
        'text_colors',
        'display_options',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'columns' => 'array',
            'text_colors' => 'array',
            'display_options' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
