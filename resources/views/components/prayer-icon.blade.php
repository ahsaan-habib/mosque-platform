@props(['prayer' => 'dhuhr', 'class' => 'h-7 w-7'])

{{--
    A line-art mark per waqt, drawn from the sun's actual position at that hour
    so the six read as one set at a glance across a room: Fajr is a sun still
    below the horizon, Sunrise is crossing it, Dhuhr is overhead, Asr has
    dropped, Maghrib is going down again, Isha is night.

    `currentColor` throughout, so the row's highlight state colours the icon
    with the text rather than needing a second rule.
--}}
@php($p = in_array($prayer, ['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'], true) ? $prayer : 'dhuhr')

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
    stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
    class="{{ $class }}" aria-hidden="true" focusable="false">

    @switch($p)
        @case('fajr')
            {{-- Dawn: the disc still under the horizon, first light above it. --}}
            <path d="M3 18h18" />
            <path d="M6.5 18a5.5 5.5 0 0 1 11 0" />
            <path d="M12 3.5v2.2M5.2 6.4l1.5 1.5M18.8 6.4l-1.5 1.5" />
            <path d="M2.5 21.5h5M16.5 21.5h5" />
            @break

        @case('sunrise')
            {{-- The disc crossing the horizon, rising. --}}
            <path d="M3 18h18" />
            <path d="M7 18a5 5 0 0 1 10 0" />
            <path d="M12 2.5v3.2M4.6 5.6l1.6 1.6M19.4 5.6l-1.6 1.6" />
            <path d="M9.4 9.6 12 7l2.6 2.6" />
            @break

        @case('dhuhr')
        @case('jumuah')
            {{-- Noon: the sun at its highest, full corona. --}}
            <circle cx="12" cy="12" r="4.2" />
            <path d="M12 2v2.4M12 19.6V22M2 12h2.4M19.6 12H22M4.9 4.9l1.7 1.7M17.4 17.4l1.7 1.7M19.1 4.9l-1.7 1.7M6.6 17.4l-1.7 1.7" />
            @break

        @case('asr')
            {{-- Afternoon: the sun off-centre and lower, light slanting. --}}
            <path d="M3 19h18" />
            <circle cx="10.5" cy="11.5" r="3.6" />
            <path d="M10.5 4.4v2M4.7 6.7l1.4 1.4M3.4 11.5h2M16.3 6.7l-1.4 1.4" />
            <path d="M16.4 15.2 19.2 12.4" />
            @break

        @case('maghrib')
            {{-- Sunset: the disc going down behind the horizon. --}}
            <path d="M3 18h18" />
            <path d="M7 18a5 5 0 0 1 10 0" />
            <path d="M12 2.5v3.2M4.6 5.6l1.6 1.6M19.4 5.6l-1.6 1.6" />
            <path d="M9.4 4.2 12 6.8l2.6-2.6" />
            @break

        @case('isha')
            {{-- Night: a crescent read from the gap between two discs. --}}
            <path d="M20 14.2A8.2 8.2 0 0 1 9.8 4a8.4 8.4 0 1 0 10.2 10.2Z" />
            <path d="M17.5 3.2 18.2 5l1.8.7-1.8.7-.7 1.8-.7-1.8L15 5l1.8-.7Z" />
            @break
    @endswitch
</svg>
