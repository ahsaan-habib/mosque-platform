<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SESSION_KEY = 'locale';

    /**
     * Return the list of locales supported by this mosque installation.
     * Reads from config/mosque.php → locales (set via MOSQUE_LOCALES in .env).
     */
    public static function supportedLocales(): array
    {
        $locales = config('mosque.locales', ['en']);

        return is_array($locales) && count($locales) > 0 ? $locales : ['en'];
    }

    public function handle(Request $request, Closure $next): Response
    {
        $supported = self::supportedLocales();
        $default   = $supported[0];

        $locale = $request->session()->get(self::SESSION_KEY, config('app.locale', $default));

        if (! in_array($locale, $supported, true)) {
            $locale = $default;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
