<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PrayerTiming extends Model
{
    protected $fillable = [
        'date',
        'day_label',
        'hijri_year',
        'hijri_month',
        'hijri_day',
        'hijri_month_name',
        'generated_year',
        'fajr',
        'sunrise',
        'dhuhr',
        'asr',
        'maghrib',
        'isha',
        'hijri_label',
        'special_label',
        'is_manual_override',
        'jumuah',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_manual_override' => 'boolean',
        ];
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('date', '>=', now()->toDateString())->orderBy('date');
    }

    public function hijriDisplay(): string
    {
        if ($this->hijri_label) {
            return $this->hijri_label;
        }

        if ($this->hijri_day && $this->hijri_month_name && $this->hijri_year) {
            return trim($this->hijri_day.' '.$this->hijri_month_name.' '.$this->hijri_year.' AH');
        }

        return '';
    }

    public function dayDisplay(): string
    {
        return $this->day_label ?: $this->date?->format('D - d M');
    }
}
