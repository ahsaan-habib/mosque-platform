@php($title = __('ui.nav.ramadan'))
@php($fmt = fn ($date) => $date->locale(app()->getLocale())->translatedFormat('l j F Y'))
@php($duration = fn (?int $m) => $m ? intdiv($m, 60).' '.__('ui.ramadan.hours').' '.str_pad((string) ($m % 60), 2, '0', STR_PAD_LEFT).' '.__('ui.ramadan.minutes') : '—')
@php($starIcon = '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12" /><rect x="6" y="6" width="12" height="12" transform="rotate(45 12 12)" /></svg>')
@extends('layouts.app')

@push('head')
    @vite(['resources/css/home.css', 'resources/js/home.js'])
@endpush

@section('content')
<div class="hx">
    {{-- Hero: a winter night with the new crescent ─────────────────────────── --}}
    <section class="hx-rmd-hero">
        <img class="hx-rmd-hero__bg" src="{{ asset('images/home/ramadan-night.webp') }}"
            srcset="{{ asset('images/home/ramadan-night-960.webp') }} 960w, {{ asset('images/home/ramadan-night.webp') }} 1672w"
            sizes="100vw" alt="" width="1672" height="941" fetchpriority="high">
        <div class="site-container relative mx-auto grid gap-10 px-6 pb-16 pt-14 md:pb-24 md:pt-24 lg:grid-cols-[1.1fr_0.9fr] lg:items-end">
            <div class="reveal space-y-6">
                <p class="hx-rmd-greeting font-arabic" lang="ar">رمضان مبارك</p>
                <p class="hx-rmd-kicker">{{ __('ui.ramadan.kicker', ['year' => $season['year']]) }}</p>
                <h1 class="hx-rmd-title">{{ $season['in_ramadan'] ? __('ui.ramadan.title_during') : __('ui.ramadan.title_before') }}</h1>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="hx-rmd-badge {{ $season['start_confirmed'] ? 'hx-rmd-badge--ok' : '' }}">
                        {{ $season['start_confirmed'] ? __('ui.ramadan.confirmed') : __('ui.ramadan.expected') }}
                    </span>
                    <span class="hx-rmd-date">
                        {{ __($season['in_ramadan'] ? 'ui.ramadan.began' : 'ui.ramadan.begins', ['date' => $fmt($season['start'])]) }}
                    </span>
                </div>
                @unless ($season['start_confirmed'])
                    <p class="hx-rmd-note">{{ __('ui.ramadan.expected_note') }}</p>
                @endunless
            </div>

            <div class="reveal hx-rmd-card">
                @if ($season['in_ramadan'])
                    <p class="hx-rmd-card__label">{{ __('ui.ramadan.day_of', ['day' => $season['day_number'], 'total' => $season['length']]) }}</p>
                    <div class="hx-rmd-progress" role="progressbar" aria-valuemin="1" aria-valuemax="{{ $season['length'] }}" aria-valuenow="{{ $season['day_number'] }}">
                        <span style="width: {{ round($season['day_number'] / $season['length'] * 100) }}%"></span>
                    </div>
                @else
                    <p class="hx-rmd-card__label">{{ __('ui.ramadan.days_left') }}</p>
                    <p class="hx-rmd-card__count">{{ $season['days_until'] }}</p>
                @endif

                @if ($focus)
                    <p class="hx-rmd-card__sub">{{ $season['in_ramadan'] ? __('ui.ramadan.today') : __('ui.ramadan.first_day') }} · {{ $fmt($focus['date']) }}</p>
                    <dl class="hx-rmd-times">
                        <div>
                            <dt>{{ __('ui.ramadan.suhoor_ends') }}</dt>
                            <dd>{{ $focus['suhoor_ends'] ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('ui.ramadan.iftar') }}</dt>
                            <dd>{{ $focus['iftar'] ?? '—' }}</dd>
                        </div>
                    </dl>
                    @if ($season['in_ramadan'] && $focus['iftar_at'])
                        <p class="hx-rmd-countdown" data-iftar-at="{{ $focus['iftar_at'] }}" hidden>
                            {{ __('ui.ramadan.iftar_in') }} <strong data-iftar-left></strong>
                        </p>
                    @endif
                    @unless ($focus['iftar'])
                        <p class="hx-rmd-card__hint">{{ __('ui.ramadan.times_pending') }}</p>
                    @endunless
                @endif
            </div>
        </div>
    </section>

    {{-- Timetable ─────────────────────────────────────────────────────────── --}}
    <section class="hx-section site-container mx-auto px-6 pb-8 pt-24">
        <p class="hx-watermark font-arabic" aria-hidden="true">رمضان</p>
        <div class="hx-head">
            <p class="section-kicker">{{ __('ui.ramadan.timetable_kicker') }}</p>
            <h2 class="section-title">{{ __('ui.ramadan.timetable_title') }}</h2>
            <div class="hx-ornament" aria-hidden="true">{!! $starIcon !!}</div>
            <p class="hx-rmd-lede">{{ __('ui.ramadan.timetable_lede') }}</p>
        </div>

        <div class="hx-panel hx-rmd-table-wrap" data-hx-reveal>
            @unless ($hasTimes)
                <p class="hx-rmd-pending">{{ __('ui.ramadan.times_pending') }}</p>
            @endunless
            <table class="hx-rmd-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.ramadan.col_day') }}</th>
                        <th scope="col">{{ __('ui.ramadan.col_date') }}</th>
                        <th scope="col">{{ __('ui.ramadan.suhoor_ends') }}</th>
                        <th scope="col">{{ __('ui.ramadan.iftar') }}</th>
                        <th scope="col" class="hx-rmd-table__fast">{{ __('ui.ramadan.fast') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                        @if ($day['number'] === 21)
                            <tr class="hx-rmd-table__divider"><td colspan="5"><span>{!! $starIcon !!} {{ __('ui.ramadan.last_ten') }}</span></td></tr>
                        @endif
                        <tr @class(['is-today' => $day['is_today'], 'is-last-ten' => $day['last_ten']])>
                            <td class="hx-rmd-table__num">{{ $day['number'] }}</td>
                            <td>{{ $day['date']->locale(app()->getLocale())->translatedFormat('D j M') }}</td>
                            <td class="hx-rmd-table__time">{{ $day['suhoor_ends'] ?? '—' }}</td>
                            <td class="hx-rmd-table__time hx-rmd-table__iftar">{{ $day['iftar'] ?? '—' }}</td>
                            <td class="hx-rmd-table__fast">{{ $duration($day['fast_minutes']) }}</td>
                        </tr>
                    @endforeach
                    <tr class="hx-rmd-table__eid">
                        <td colspan="5">
                            <span class="hx-rmd-badge {{ $season['eid_confirmed'] ? 'hx-rmd-badge--ok' : '' }}">{{ $season['eid_confirmed'] ? __('ui.ramadan.confirmed') : __('ui.ramadan.expected') }}</span>
                            <strong>{{ __('ui.ramadan.eid') }}</strong> · {{ $fmt($season['eid']) }}
                            <span class="hx-rmd-table__eid-note">{{ __('ui.ramadan.eid_note') }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- What is Ramadan? ──────────────────────────────────────────────────── --}}
    <section class="hx-section site-container mx-auto px-6 pb-8 pt-24">
        <div class="hx-head">
            <p class="section-kicker">{{ __('ui.ramadan.about_kicker') }}</p>
            <h2 class="section-title">{{ __('ui.ramadan.about_title') }}</h2>
            <div class="hx-ornament" aria-hidden="true">{!! $starIcon !!}</div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['month_title', 'month_text', null],
                ['quran_title', 'quran_text', 'quran_ref'],
                ['fast_title', 'fast_text', 'fast_ref'],
                ['eid_title', 'eid_text', null],
            ] as [$heading, $text, $ref])
                <article class="hx-rmd-fact hx-tilt" data-hx-tilt data-hx-reveal>
                    <span class="hx-rmd-fact__num">{{ $loop->iteration }}</span>
                    <h3>{{ __('ui.ramadan.'.$heading) }}</h3>
                    <p>{{ __('ui.ramadan.'.$text) }}</p>
                    @if ($ref)
                        <p class="hx-rmd-fact__ref">{{ __('ui.ramadan.'.$ref) }}</p>
                    @endif
                </article>
            @endforeach
        </div>
        <div class="mb-12 mt-12 flex flex-wrap justify-center gap-3">
            <a href="{{ route('prayer.live') }}" class="hx-btn hx-btn--primary">{{ __('ui.ramadan.prayer_times') }}</a>
            <a href="{{ route('events.index') }}" class="hx-btn hx-btn--ghost">{{ __('ui.ramadan.all_events') }}</a>
        </div>
    </section>
</div>

<script>
    // Live "iftar in 2 h 14 min" during Ramadan, from the timetable's Maghrib.
    (function () {
        var el = document.querySelector('[data-iftar-at]');
        if (!el) return;
        var at = new Date(el.dataset.iftarAt).getTime();
        var out = el.querySelector('[data-iftar-left]');
        function tick() {
            var left = Math.round((at - Date.now()) / 60000);
            if (left <= 0) { el.hidden = true; return; }
            out.textContent = Math.floor(left / 60) + ' {{ __('ui.ramadan.hours') }} ' + String(left % 60).padStart(2, '0') + ' {{ __('ui.ramadan.minutes') }}';
            el.hidden = false;
        }
        tick();
        setInterval(tick, 30000);
    })();
</script>
@endsection
