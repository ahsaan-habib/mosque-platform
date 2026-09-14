<?php

/*
|--------------------------------------------------------------------------
| Mosque Configuration
|--------------------------------------------------------------------------
|
| This file centralizes all mosque-specific configuration values.
| Override any of these in your .env file using the corresponding
| environment variable. See .env.example for the full list.
|
| This is the primary file to adapt when deploying for a new mosque.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Mosque Identity
    |--------------------------------------------------------------------------
    |
    | Set the mosque's public name and optional Arabic/native-script name.
    | MOSQUE_NAME_ARABIC can include Arabic, Urdu, Bengali, or any script.
    |
    */

    'name'         => env('MOSQUE_NAME', 'Your Mosque'),
    'name_native'  => env('MOSQUE_NAME_NATIVE', ''),   // e.g. Arabic, Urdu, Bengali name

    /*
    |--------------------------------------------------------------------------
    | Location and Timezone
    |--------------------------------------------------------------------------
    |
    | Set the mosque's city/country for display and the IANA timezone for
    | accurate prayer-time calculation and display.
    |
    | Common timezones:
    |   Europe/Helsinki, Europe/London, America/New_York,
    |   America/Chicago, Asia/Karachi, Asia/Dhaka, Asia/Dubai,
    |   Asia/Kuala_Lumpur, Africa/Cairo, Australia/Sydney
    |
    */

    'location' => env('MOSQUE_LOCATION', 'City, Country'),
    'timezone'  => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Geographic Coordinates
    |--------------------------------------------------------------------------
    |
    | Used for automatic prayer-time calculation. Find the mosque's latitude
    | and longitude via Google Maps (right-click → "What's here?").
    |
    | Examples:
    |   Mecca:    latitude=21.3891, longitude=39.8579
    |   Istanbul: latitude=41.0082, longitude=28.9784
    |   London:   latitude=51.5074, longitude=-0.1278
    |   New York: latitude=40.7128, longitude=-74.0060
    |   Karachi:  latitude=24.8607, longitude=67.0011
    |
    */

    'latitude'  => (float) env('MOSQUE_LATITUDE', 0.0),
    'longitude' => (float) env('MOSQUE_LONGITUDE', 0.0),

    /*
    |--------------------------------------------------------------------------
    | Prayer Time Calculation
    |--------------------------------------------------------------------------
    |
    | fajr_angle / isha_angle: The solar depression angle (degrees below horizon)
    |   used to calculate Fajr and Isha times.
    |
    | Common conventions:
    |   MWL  (Muslim World League):        Fajr=18°, Isha=17°
    |   ISNA (North America):              Fajr=15°, Isha=15°
    |   Egypt (Egyptian Auth.):            Fajr=19.5°, Isha=17.5°
    |   Umm al-Qura (Saudi Arabia):        Fajr=18.5°, Isha=90min after Maghrib
    |   Karachi / Hanafi:                  Fajr=18°, Isha=18°
    |   Tehran:                             Fajr=17.7°, Isha=14°
    |
    | asr_method: 'standard' (Shafi'i / majority) or 'hanafi'
    |
    | offsets: Fine-tune any prayer time in minutes (positive or negative).
    |   Applied after calculation. Useful for local adjustments.
    |
    */

    'fajr_angle' => (float) env('MOSQUE_FAJR_ANGLE', 18.0),
    'isha_angle' => (float) env('MOSQUE_ISHA_ANGLE', 17.0),
    'asr_method' => env('MOSQUE_ASR_METHOD', 'standard'),   // 'standard' or 'hanafi'

    'offsets' => [
        'fajr'    => (int) env('MOSQUE_OFFSET_FAJR', 0),
        'sunrise' => (int) env('MOSQUE_OFFSET_SUNRISE', 0),
        'dhuhr'   => (int) env('MOSQUE_OFFSET_DHUHR', 0),
        'asr'     => (int) env('MOSQUE_OFFSET_ASR', 0),
        'maghrib' => (int) env('MOSQUE_OFFSET_MAGHRIB', 0),
        'isha'    => (int) env('MOSQUE_OFFSET_ISHA', 0),
    ],

    /*
    |--------------------------------------------------------------------------
    | Iqama (Congregation) Times
    |--------------------------------------------------------------------------
    |
    | The azan time is when the prayer window opens; the iqama is when the
    | congregation actually stands. A mosque sets its own iqama times, so every
    | one of these can be typed in per day in the admin — this is only what is
    | shown when nobody has.
    |
    | `offset` is minutes after the azan — Fajr +20, Dhuhr +10, Asr +10,
    | Maghrib +5, Isha +15 is what ships here. Change them per mosque in .env,
    | override any single day in the admin, or set a fixed time across a date
    | range with the bulk tool (Isha at 18:15 all winter, say).
    |
    |   Fajr 04:01 → +20 → 04:21
    |   Maghrib 20:39 → +5 → 20:44
    |
    | `round` is optional and off by default. Set it to 15 for a prayer whose
    | congregation is announced on the quarter hour (04:21 → 04:30) rather than
    | at whatever minute the offset lands on. Rounding is always *up*, so the
    | iqama can never fall before the offset allows.
    |
    */

    'iqama' => [
        'fajr'    => ['offset' => (int) env('MOSQUE_IQAMA_FAJR_OFFSET', 20),    'round' => (int) env('MOSQUE_IQAMA_FAJR_ROUND', 0)],
        'dhuhr'   => ['offset' => (int) env('MOSQUE_IQAMA_DHUHR_OFFSET', 10),   'round' => (int) env('MOSQUE_IQAMA_DHUHR_ROUND', 0)],
        'asr'     => ['offset' => (int) env('MOSQUE_IQAMA_ASR_OFFSET', 10),     'round' => (int) env('MOSQUE_IQAMA_ASR_ROUND', 0)],
        'maghrib' => ['offset' => (int) env('MOSQUE_IQAMA_MAGHRIB_OFFSET', 5),  'round' => (int) env('MOSQUE_IQAMA_MAGHRIB_ROUND', 0)],
        'isha'    => ['offset' => (int) env('MOSQUE_IQAMA_ISHA_OFFSET', 15),    'round' => (int) env('MOSQUE_IQAMA_ISHA_ROUND', 0)],
        'jumuah'  => ['offset' => (int) env('MOSQUE_IQAMA_JUMUAH_OFFSET', 15),  'round' => (int) env('MOSQUE_IQAMA_JUMUAH_ROUND', 0)],
        // Sunrise is not a prayer, so it never has a congregation time.
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Languages (Locales)
    |--------------------------------------------------------------------------
    |
    | List the locale codes the mosque wants to support as a comma-separated
    | string in MOSQUE_LOCALES. The first locale is the site default.
    |
    | Each locale must have a corresponding file in lang/{locale}/ui.php.
    | Built-in locales: en (English), fi (Finnish), ar (Arabic).
    |
    | Examples:
    |   MOSQUE_LOCALES=en              (English only)
    |   MOSQUE_LOCALES=en,ar           (English + Arabic)
    |   MOSQUE_LOCALES=fi,en           (Finnish + English — original Joensuu setup)
    |   MOSQUE_LOCALES=en,fr,ar        (English, French, Arabic)
    |   MOSQUE_LOCALES=en,ur           (English + Urdu — add lang/ur/ui.php)
    |   MOSQUE_LOCALES=en,bn           (English + Bengali)
    |   MOSQUE_LOCALES=en,tr           (English + Turkish)
    |
    */

    'locales' => array_filter(
        array_map('trim', explode(',', env('MOSQUE_LOCALES', 'en')))
    ),

    /*
    |--------------------------------------------------------------------------
    | Contact and Social
    |--------------------------------------------------------------------------
    |
    | These are the seed/demo defaults. All contact details can be changed
    | through the admin panel after first deployment.
    |
    */

    'contact_email' => env('MOSQUE_CONTACT_EMAIL', 'admin@mosque.local'),
    'contact_phone' => env('MOSQUE_CONTACT_PHONE', ''),
    'address'       => env('MOSQUE_ADDRESS', ''),

    /*
    |--------------------------------------------------------------------------
    | Default Admin Credentials (seeder only)
    |--------------------------------------------------------------------------
    |
    | Used only during initial database seeding. Change the admin password
    | immediately after first login. Never use these defaults in production.
    |
    */

    'admin_email'    => env('MOSQUE_ADMIN_EMAIL', 'admin@mosque.local'),
    'admin_name'     => env('MOSQUE_ADMIN_NAME', 'Mosque Admin'),
    'admin_password' => env('MOSQUE_ADMIN_PASSWORD', 'password'),

];
