<?php

namespace App\Support;

use App\Models\PrayerTiming;
use Illuminate\Support\Collection;

/**
 * The day's prayers as the screens draw them.
 *
 * This exists because the same six rows were built in three places — the
 * home controller, the standalone live entry point, and the views on top of
 * them — and they had already drifted. One builder, one shape.
 */
class PrayerSchedule
{
    /**
     * A row per prayer:
     *
     *   key    'fajr' … 'isha' — stable, so CSS and JS can address a prayer
     *          without matching a translated name
     *   name   the translated label ('Jumuah' on a Friday that has one)
     *   time   the azan time, 'H:i:s' — when the window opens
     *   iqama  when the congregation stands, 'H:i', or null for sunrise
     *   iqama_is_default  whether that came from the rule rather than the mosque
     */
    public static function rows(?PrayerTiming $timing): Collection
    {
        if (! $timing) {
            return collect();
        }

        $isJumuah = self::showsJumuah($timing);

        return collect([
            self::row($timing, 'fajr', __('ui.prayer.fajr')),
            // Sunrise closes Fajr's window; it is not prayed, so it has no
            // congregation and the screens show a dash rather than a time.
            self::row($timing, 'sunrise', __('ui.prayer.sunrise')),
            $isJumuah
                ? self::row($timing, 'dhuhr', __('ui.prayer.jumuah'), 'jumuah')
                : self::row($timing, 'dhuhr', __('ui.prayer.dhuhr')),
            self::row($timing, 'asr', __('ui.prayer.asr')),
            self::row($timing, 'maghrib', __('ui.prayer.maghrib')),
            self::row($timing, 'isha', __('ui.prayer.isha')),
        ]);
    }

    /**
     * @param  string  $key     the row's identity, and the azan column
     * @param  ?string $source  a different column to read from, when the
     *                          occasion renames the prayer (Friday's Jumuah)
     */
    protected static function row(PrayerTiming $timing, string $key, string $name, ?string $source = null): array
    {
        $source ??= $key;

        return [
            'key'              => $key,
            'name'             => $name,
            'time'             => self::normalize($timing->{$source}),
            'iqama'            => $timing->iqamaFor($source),
            'iqama_is_default' => ! $timing->hasExplicitIqamaFor($source),
        ];
    }

    public static function showsJumuah(?PrayerTiming $timing): bool
    {
        return (bool) ($timing?->date?->isFriday() && filled($timing?->jumuah));
    }

    /**
     * Times arrive as 'H:i' from some sources and 'H:i:s' from others; the
     * countdown script parses one of them.
     */
    public static function normalize(?string $time): ?string
    {
        if (! filled($time)) {
            return null;
        }

        $time = trim($time);

        return preg_match('/^\d{2}:\d{2}$/', $time) ? $time.':00' : $time;
    }
}
