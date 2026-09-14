@props(['prayers'])

{{--
    The day's prayers: name, azan, iqama.

    One component for both live screens — the 1920x1080 TV board and the
    responsive page — because they had already drifted once and this table is
    the part of both that people actually read. Sizes here are fluid; the TV
    view overrides them under `.tv-scale`, where the stage is a fixed pixel
    canvas rather than a viewport.
--}}

<div class="prayer-times-head" aria-hidden="true">
    <span class="prayer-times-head__cell">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
            <path d="M4 21h16" />
            <path d="M7 21V9.5L12 5l5 4.5V21" />
            <path d="M12 5V2.6" />
            <path d="M10.2 21v-4a1.8 1.8 0 0 1 3.6 0v4" />
        </svg>
        <span>{{ __('ui.prayer.prayer_label') }}</span>
    </span>
    <span class="prayer-times-head__cell prayer-times-head__cell--time">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
            <path d="M4 9.5v5h3l4 3.5V6L7 9.5H4Z" />
            <path d="M15.2 9.2a4 4 0 0 1 0 5.6" />
            <path d="M17.9 6.5a7.8 7.8 0 0 1 0 11" />
        </svg>
        <span>{{ __('ui.prayer.azan_time') }}</span>
    </span>
    <span class="prayer-times-head__cell prayer-times-head__cell--time">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="prayer-times-head__icon">
            <circle cx="12" cy="12" r="8.4" />
            <path d="M12 7.4V12l3 1.8" />
        </svg>
        <span>{{ __('ui.prayer.iqama_time') }}</span>
    </span>
</div>

<div class="prayer-live-table" data-prayer-rows>
    @forelse ($prayers as $prayer)
        <article class="prayer-live-row prayer-times-row" data-prayer-key="{{ $prayer['key'] }}"
            data-prayer-time="{{ $prayer['time'] }}">
            <div class="prayer-times-row__name">
                <span class="prayer-times-row__icon" aria-hidden="true">
                    <x-prayer-icon :prayer="$prayer['key']" class="prayer-times-row__glyph" />
                </span>
                <span class="prayer-times-row__text">
                    <span class="prayer-times-row__label">{{ $prayer['name'] }}</span>
                    {{-- Hidden until a screen's script marks the row current. --}}
                    <span class="prayer-times-row__now">
                        <span class="prayer-times-row__now-dot"></span>{{ __('ui.prayer.now') }}
                    </span>
                </span>
            </div>
            <p class="prayer-digital prayer-times-row__azan">
                {{ \Illuminate\Support\Carbon::createFromFormat('H:i:s', $prayer['time'])->format('H:i') }}
            </p>
            <p class="prayer-digital prayer-times-row__iqama">
                {{-- Sunrise is not prayed, so it has no congregation and shows a
                     dash rather than an invented time. --}}
                {{ $prayer['iqama'] ?? '—' }}
            </p>
        </article>
    @empty
        <div class="prayer-live-card">{{ __('ui.prayer.today_soon') }}</div>
    @endforelse
</div>

