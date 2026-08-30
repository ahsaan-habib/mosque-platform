<?php

/*
|--------------------------------------------------------------------------
| Web Push (VAPID) Configuration
|--------------------------------------------------------------------------
|
| Browser push notifications are delivered through the Web Push protocol,
| which authenticates this server to the browser vendor's push service with
| a VAPID key pair. Generate one with:
|
|   php artisan push:vapid-keys
|
| and copy the printed values into .env. Without a key pair nothing can be
| delivered, so the UI says so plainly rather than drawing a dead switch.
|
*/

return [

    'vapid' => [
        // Contact for the push service if deliveries misbehave. Must be a
        // mailto: or https: URI — push services reject anything else.
        'subject'     => env('VAPID_SUBJECT', 'mailto:'.env('MOSQUE_CONTACT_EMAIL', 'admin@mosque.local')),
        'public_key'  => env('VAPID_PUBLIC_KEY'),
        'private_key' => env('VAPID_PRIVATE_KEY'),
    ],

    /*
    | Time-to-live handed to the push service, in seconds. A prayer reminder
    | that could not be delivered within the window is worthless — the prayer
    | has been and gone — so it expires rather than arriving late.
    */
    'ttl' => (int) env('PUSH_TTL', 600),

    /*
    | How far either side of the intended moment a reminder may still be sent.
    | The dispatcher runs once a minute; this absorbs a late or skipped cron
    | tick without ever resurrecting a reminder from hours ago.
    */
    'window_minutes' => (int) env('PUSH_WINDOW_MINUTES', 2),

    /*
    | Advance-notice choices offered in the UI, in minutes before the prayer.
    | 0 means "at prayer time". Both the browser form and the server-side
    | validation read this list, so adding a choice here adds it everywhere.
    */
    'advance_choices' => [0, 5, 10, 15, 20, 30, 45, 60],

    'default_advance_minutes' => (int) env('PUSH_DEFAULT_ADVANCE_MINUTES', 15),

    /*
    | Prayers a reader may be reminded about, in the order they are shown.
    */
    'prayers' => ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'],

    /*
    | A subscription the push service has rejected this many times in a row is
    | dropped: an endpoint that is gone stays gone, and retrying it for ever
    | is a request per minute spent on nobody.
    */
    'max_failures' => (int) env('PUSH_MAX_FAILURES', 5),

];
