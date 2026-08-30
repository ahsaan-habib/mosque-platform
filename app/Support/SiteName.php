<?php

namespace App\Support;

/**
 * Splits a mosque's name into its Latin and Arabic halves.
 *
 * The name is one settings field — "Joensuu Moskeija (PKIY)مسجد يوينسو" — with
 * the two scripts run together and often no space between them. Set as a
 * single line it reads as a collision: Latin letterforms butting into Arabic
 * ones, wrapping wherever the box happens to end.
 *
 * Splitting is done here rather than by asking admins for two fields, because
 * one name in one box is what a mosque actually has, and a second field is a
 * second thing to keep in step for every language.
 */
class SiteName
{
    /** Arabic, Arabic Supplement/Extended, and the presentation forms. */
    protected const ARABIC = '\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}';

    /**
     * @return array{latin: ?string, arabic: ?string}
     */
    public static function parts(?string $name): array
    {
        $name = trim((string) $name);

        if ($name === '') {
            return ['latin' => null, 'arabic' => null];
        }

        if (! preg_match('/['.self::ARABIC.']/u', $name)) {
            return ['latin' => $name, 'arabic' => null];
        }

        // The Arabic half is everything from the first Arabic letter to the
        // last. Anything outside that run — a "(PKIY)" before it, a stray word
        // after — belongs to the Latin half, so neither script loses a piece
        // of itself to the other.
        preg_match('/^(.*?)(['.self::ARABIC.'][\s\S]*['.self::ARABIC.']|['.self::ARABIC.'])(.*)$/u', $name, $m);

        $latin = self::tidy(($m[1] ?? '').' '.($m[3] ?? ''));
        $arabic = self::tidy($m[2] ?? '');

        return [
            'latin' => $latin !== '' ? $latin : null,
            'arabic' => $arabic !== '' ? $arabic : null,
        ];
    }

    /**
     * Collapse whitespace, and drop punctuation left dangling by the split —
     * a name ending in a lone "-" or "|" is the seam showing.
     */
    protected static function tidy(string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', trim($value));

        return trim((string) $value, " \t\n\r\0\x0B-–—|,·•");
    }
}
