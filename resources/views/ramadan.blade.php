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

    {{-- Poster download: the monthly poster's look, suhoor/iftar or all prayers ─ --}}
    @if ($hasTimes)
        <section class="hx-section site-container mx-auto px-6 pb-8 pt-16" id="poster">
            <div class="hx-head">
                <p class="section-kicker">{{ __('ui.ramadan.poster_kicker') }}</p>
                <h2 class="section-title">{{ __('ui.ramadan.poster_heading') }}</h2>
                <div class="hx-ornament" aria-hidden="true">{!! $starIcon !!}</div>
                <p class="hx-rmd-lede">{{ __('ui.ramadan.poster_lede') }}</p>
            </div>

            <div class="hx-panel hx-rmd-poster" data-hx-reveal data-rmd-poster
                data-src-fasting="{{ route('ramadan.poster') }}"
                data-src-all="{{ route('ramadan.poster', ['prayers' => 'all']) }}"
                data-name="ramadan-{{ $season['year'] }}">
                <div class="hx-rmd-poster__controls">
                    <fieldset class="hx-rmd-choice">
                        <legend class="sr-only">{{ __('ui.ramadan.poster_heading') }}</legend>
                        <label>
                            <input type="radio" name="rmd-poster-prayers" value="fasting" checked>
                            <span>{{ __('ui.ramadan.poster_fasting') }}</span>
                        </label>
                        <label>
                            <input type="radio" name="rmd-poster-prayers" value="all">
                            <span>{{ __('ui.ramadan.poster_all') }}</span>
                        </label>
                    </fieldset>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" class="hx-btn hx-btn--primary" data-rmd-download="png">{{ __('ui.ramadan.download_png') }}</button>
                        <button type="button" class="hx-btn hx-btn--ghost" data-rmd-download="pdf">{{ __('ui.ramadan.download_pdf') }}</button>
                    </div>
                    <p class="hx-rmd-poster__status" data-rmd-status aria-live="polite"></p>
                </div>
                <div class="hx-rmd-poster__preview">
                    <img src="{{ route('ramadan.poster') }}" alt="{{ __('ui.ramadan.poster_alt') }}" loading="lazy" data-rmd-preview>
                </div>
            </div>
        </section>
    @endif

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

    // The poster: preview the chosen version, then save it as PNG or PDF.
    (function () {
        var box = document.querySelector('[data-rmd-poster]');
        if (!box) return;
        var preview = box.querySelector('[data-rmd-preview]');
        var status = box.querySelector('[data-rmd-status]');
        var busy = false;

        function choice() {
            return box.querySelector('input[name="rmd-poster-prayers"]:checked').value;
        }
        function source() {
            return choice() === 'all' ? box.dataset.srcAll : box.dataset.srcFasting;
        }

        box.querySelectorAll('input[name="rmd-poster-prayers"]').forEach(function (input) {
            input.addEventListener('change', function () { preview.src = source(); });
        });

        // Draw the SVG at twice its size so print and phone screens stay sharp.
        function render() {
            return fetch(source(), { credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (svg) {
                    var vb = svg.match(/viewBox="0 0 ([\d.]+) ([\d.]+)"/) || [];
                    var w = Math.round(+vb[1] || 1240), h = Math.round(+vb[2] || 1754), scale = 2;
                    var url = URL.createObjectURL(new Blob([svg], { type: 'image/svg+xml;charset=utf-8' }));
                    return new Promise(function (resolve, reject) {
                        var img = new Image();
                        img.onload = function () {
                            var canvas = document.createElement('canvas');
                            canvas.width = w * scale;
                            canvas.height = h * scale;
                            var ctx = canvas.getContext('2d');
                            ctx.fillStyle = '#ffffff';
                            ctx.fillRect(0, 0, canvas.width, canvas.height);
                            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                            URL.revokeObjectURL(url);
                            resolve(canvas);
                        };
                        img.onerror = function () { URL.revokeObjectURL(url); reject(new Error('image')); };
                        img.src = url;
                    });
                });
        }

        // A one-page A4 PDF holding the poster as a JPEG, centred with a margin.
        function pdf(jpeg, w, h) {
            var pageW = 595.28, pageH = 841.89, margin = 24;
            var s = Math.min((pageW - 2 * margin) / w, (pageH - 2 * margin) / h);
            var dw = w * s, dh = h * s, x = (pageW - dw) / 2, y = (pageH - dh) / 2;
            var enc = new TextEncoder(), parts = [], offsets = [], length = 0;
            function put(p) { var b = typeof p === 'string' ? enc.encode(p) : p; parts.push(b); length += b.length; }
            function obj(n, write) { offsets[n] = length; put(n + ' 0 obj\n'); write(); put('\nendobj\n'); }
            var draw = 'q ' + dw.toFixed(2) + ' 0 0 ' + dh.toFixed(2) + ' ' + x.toFixed(2) + ' ' + y.toFixed(2) + ' cm /Im0 Do Q';

            put('%PDF-1.4\n');
            obj(1, function () { put('<< /Type /Catalog /Pages 2 0 R >>'); });
            obj(2, function () { put('<< /Type /Pages /Kids [3 0 R] /Count 1 >>'); });
            obj(3, function () { put('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + pageW + ' ' + pageH + '] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>'); });
            obj(4, function () {
                put('<< /Type /XObject /Subtype /Image /Width ' + w + ' /Height ' + h + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + jpeg.length + ' >>\nstream\n');
                put(jpeg);
                put('\nendstream');
            });
            obj(5, function () { put('<< /Length ' + draw.length + ' >>\nstream\n' + draw + '\nendstream'); });
            var xref = length;
            put('xref\n0 6\n0000000000 65535 f \n' + offsets.slice(1).map(function (o) { return String(o).padStart(10, '0') + ' 00000 n \n'; }).join(''));
            put('trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF\n');
            return new Blob(parts, { type: 'application/pdf' });
        }

        function save(blob, ext) {
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = box.dataset.name + (choice() === 'all' ? '-all-prayers' : '-suhoor-iftar') + '.' + ext;
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
        }

        box.querySelectorAll('[data-rmd-download]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (busy) return;
                busy = true;
                status.textContent = @json(__('ui.ramadan.poster_preparing'));
                var kind = button.dataset.rmdDownload;
                render()
                    .then(function (canvas) {
                        return new Promise(function (resolve) {
                            canvas.toBlob(function (blob) { resolve({ canvas: canvas, blob: blob }); }, kind === 'pdf' ? 'image/jpeg' : 'image/png', 0.92);
                        });
                    })
                    .then(function (r) {
                        if (kind === 'png') return save(r.blob, 'png');
                        return r.blob.arrayBuffer().then(function (buf) {
                            save(pdf(new Uint8Array(buf), r.canvas.width, r.canvas.height), 'pdf');
                        });
                    })
                    .catch(function () {})
                    .then(function () { busy = false; status.textContent = ''; });
            });
        });
    })();
</script>
@endsection
