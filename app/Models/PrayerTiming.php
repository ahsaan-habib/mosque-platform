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
        'iqama_fajr',
        'iqama_dhuhr',
        'iqama_asr',
        'iqama_maghrib',
        'iqama_isha',
        'iqama_jumuah',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_manual_override' => 'boolean',
        ];
    }

    /**
     * The prayers that have a congregation. Sunrise is not one of them.
     */
    public const IQAMA_PRAYERS = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'];

    /**
     * When the congregation stands for a prayer, as 'H:i'.
     *
     * Either what the mosque typed for this day, or — when they have not — the
     * azan time pushed forward by the rule in config/mosque.php. Null when
     * there is no azan time to derive from, or for a prayer with no
     * congregation.
     */
    public function iqamaFor(string $prayer): ?string
    {
        $explicit = $this->explicitIqamaFor($prayer);

        if ($explicit !== null) {
            return $explicit;
        }

        return static::deriveIqama($this->{$prayer} ?? null, $prayer);
    }

    /**
     * Only what a person typed — null when the shown time is derived. This is
     * what an admin form binds to, so an untouched field stays untouched and
     * keeps following the rule rather than being frozen on first save.
     */
    public function explicitIqamaFor(string $prayer): ?string
    {
        if (! in_array($prayer, self::IQAMA_PRAYERS, true)) {
            return null;
        }

        $value = $this->{'iqama_'.$prayer} ?? null;

        return filled($value) ? substr((string) $value, 0, 5) : null;
    }

    public function hasExplicitIqamaFor(string $prayer): bool
    {
        return $this->explicitIqamaFor($prayer) !== null;
    }

    /**
     * The default congregation time for an azan time: at least `offset`
     * minutes later, then rounded *up* to the next `round` minutes so it lands
     * on the kind of number a congregation is called for. A time already on the
     * boundary is left alone rather than pushed a whole step further.
     */
    public static function deriveIqama(?string $azan, string $prayer): ?string
    {
        if (blank($azan) || ! in_array($prayer, self::IQAMA_PRAYERS, true)) {
            return null;
        }

        $rule = config('mosque.iqama.'.$prayer);

        if (! is_array($rule)) {
            return null;
        }

        [$hours, $minutes] = array_pad(array_map('intval', explode(':', substr((string) $azan, 0, 5))), 2, 0);

        $total = $hours * 60 + $minutes + (int) ($rule['offset'] ?? 0);
        $round = (int) ($rule['round'] ?? 0);

        if ($round > 0) {
            $total = (int) (ceil($total / $round) * $round);
        }

        // A congregation just before midnight wraps rather than overflowing.
        $total %= 1440;

        return sprintf('%02d:%02d', intdiv($total, 60), $total % 60);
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
