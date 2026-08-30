@php($title = $timing->exists ? 'Edit Prayer Timing' : 'New Prayer Timing')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer Timings</p>
            <h1 class="section-title">{{ $timing->exists ? 'Edit prayer timing' : 'Create prayer timing' }}</h1>
        </div>
    </div>

    <form method="POST" action="{{ $timing->exists ? route('admin.prayer-timings.update', $timing) : route('admin.prayer-timings.store') }}" class="admin-form-grid">
        @csrf
        @if($timing->exists) @method('PUT') @endif

        <div><label class="form-label">Date</label><input class="form-input" type="date" name="date" value="{{ old('date', $timing->date?->format('Y-m-d')) }}" required></div>
        <div><label class="form-label">Day Label</label><input class="form-input" name="day_label" value="{{ old('day_label', $timing->day_label) }}" placeholder="Fri - 28 Mar"></div>
        <div><label class="form-label">Hijri Year</label><input class="form-input" type="number" min="1" max="3000" name="hijri_year" value="{{ old('hijri_year', $timing->hijri_year) }}"></div>
        <div><label class="form-label">Hijri Month</label><input class="form-input" type="number" min="1" max="12" name="hijri_month" value="{{ old('hijri_month', $timing->hijri_month) }}"></div>
        <div><label class="form-label">Hijri Day</label><input class="form-input" type="number" min="1" max="30" name="hijri_day" value="{{ old('hijri_day', $timing->hijri_day) }}"></div>
        <div><label class="form-label">Hijri Month Name</label><input class="form-input" name="hijri_month_name" value="{{ old('hijri_month_name', $timing->hijri_month_name) }}" placeholder="Ramadan / Shawwal / Muharram"></div>

        <div><label class="form-label">Fajr</label><input class="form-input" type="time" name="fajr" value="{{ old('fajr', $timing->fajr ? substr($timing->fajr, 0, 5) : '') }}" required></div>
        <div><label class="form-label">Sunrise</label><input class="form-input" type="time" name="sunrise" value="{{ old('sunrise', $timing->sunrise ? substr($timing->sunrise, 0, 5) : '') }}" required></div>
        <div><label class="form-label">Dhuhr</label><input class="form-input" type="time" name="dhuhr" value="{{ old('dhuhr', $timing->dhuhr ? substr($timing->dhuhr, 0, 5) : '') }}" required></div>
        <div><label class="form-label">Asr</label><input class="form-input" type="time" name="asr" value="{{ old('asr', $timing->asr ? substr($timing->asr, 0, 5) : '') }}" required></div>
        <div><label class="form-label">Maghrib</label><input class="form-input" type="time" name="maghrib" value="{{ old('maghrib', $timing->maghrib ? substr($timing->maghrib, 0, 5) : '') }}" required></div>
        <div><label class="form-label">Isha</label><input class="form-input" type="time" name="isha" value="{{ old('isha', $timing->isha ? substr($timing->isha, 0, 5) : '') }}" required></div>

        <div><label class="form-label">Hijri Label Override</label><input class="form-input" name="hijri_label" value="{{ old('hijri_label', $timing->hijri_label) }}" placeholder="Optional custom text"></div>
        <div><label class="form-label">Jumuah</label><input class="form-input" type="time" name="jumuah" value="{{ old('jumuah', $timing->jumuah ? substr((string) $timing->jumuah, 0, 5) : '') }}"></div>
        <div><label class="form-label">Special Label</label><input class="form-input" name="special_label" value="{{ old('special_label', $timing->special_label) }}" placeholder="Eid, guest imam, event"></div>

        {{-- Iqama times. Every one of these may be left blank, and blank is not
             "missing" — it means this day follows the offsets in
             config/mosque.php, so a change to those still reaches it. --}}
        <div class="md:col-span-2">
            <p class="section-kicker">Iqama</p>
            <h2 class="section-title text-2xl">Congregation times</h2>
            <p class="mt-2 text-sm text-slate-600">
                Leave a field empty to follow the mosque default
                ({{ collect(\App\Models\PrayerTiming::IQAMA_PRAYERS)
                    ->map(fn ($p) => ucfirst($p) . ' +' . (int) config("mosque.iqama.$p.offset"))
                    ->implode(', ') }} minutes after azan).
                Fill one in only when this particular day differs.
            </p>
        </div>

        @foreach (\App\Models\PrayerTiming::IQAMA_PRAYERS as $iqamaPrayer)
            @php($autoIqama = \App\Models\PrayerTiming::deriveIqama($timing->{$iqamaPrayer} ?? null, $iqamaPrayer))
            <div>
                <label class="form-label">Iqama — {{ ucfirst($iqamaPrayer) }}</label>
                <input class="form-input" type="time" name="iqama_{{ $iqamaPrayer }}"
                    value="{{ old("iqama_$iqamaPrayer", $timing->explicitIqamaFor($iqamaPrayer)) }}">
                <p class="mt-1 text-xs text-slate-500">
                    @if ($autoIqama)
                        Default: {{ $autoIqama }}
                    @else
                        Set the {{ ucfirst($iqamaPrayer) }} azan time first.
                    @endif
                </p>
            </div>
        @endforeach
        <div class="md:col-span-2"><label class="form-label">Notes</label><textarea class="form-input min-h-32" name="notes">{{ old('notes', $timing->notes) }}</textarea></div>
        <div class="md:col-span-2 flex gap-3"><button class="admin-button">{{ $timing->exists ? 'Save changes' : 'Create prayer timing' }}</button></div>
    </form>
@endsection
