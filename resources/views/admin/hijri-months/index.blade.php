@php($title = 'Hijri Months')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer</p>
            <h1 class="section-title">Hijri Months {{ $year }}</h1>
            <p class="section-copy">Enter the day each Hijri month began, as announced. Every day's Hijri date in the timetable, the posters and the live screen is counted from these dates.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.hijri-months.index', ['year' => $year - 1]) }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 hover:border-emerald-300">← {{ $year - 1 }}</a>
            <a href="{{ route('admin.hijri-months.index', ['year' => $year + 1]) }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-2 text-sm text-slate-700 hover:border-emerald-300">{{ $year + 1 }} →</a>
        </div>
    </div>

    <div class="rounded-2xl border border-emerald-300/40 bg-emerald-50/60 px-5 py-4 text-sm text-emerald-900">
        <p><strong>For a new year:</strong> open it with the arrow above, correct the dates that differ from the announcement (rows marked <em>estimate</em> are calculated and may be a day out), and press <strong>Save and update timetable</strong>.</p>
        <p class="mt-1">A month ends the day before the next one begins, so each month comes out 29 or 30 days. Copying a poster to the next month fills in its "… ends – … begins" line from these dates.</p>
    </div>

    <form method="POST" action="{{ route('admin.hijri-months.update') }}" class="space-y-4" id="hijri-months-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="year" value="{{ $year }}">

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Hijri month</th>
                        <th>Begins on</th>
                        <th>Days</th>
                        <th>Source</th>
                        <th>Timetable shows that day</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($months as $i => $month)
                        <tr>
                            <td class="whitespace-nowrap font-medium">
                                {{ $month['name'] }} {{ $month['year'] }}
                                <input type="hidden" name="months[{{ $i }}][hijri_year]" value="{{ $month['year'] }}">
                                <input type="hidden" name="months[{{ $i }}][hijri_month]" value="{{ $month['month'] }}">
                            </td>
                            <td>
                                <input type="date" class="form-input" data-month-start
                                    name="months[{{ $i }}][starts_on]"
                                    value="{{ old("months.$i.starts_on", $month['starts_on']->toDateString()) }}" required>
                            </td>
                            <td data-month-length class="whitespace-nowrap">—</td>
                            <td class="whitespace-nowrap">
                                @if ($month['saved'])
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800">Saved</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800" title="Calculated: {{ $month['estimate']->format('d M Y') }}">Estimate</span>
                                @endif
                            </td>
                            <td class="text-sm text-slate-500">{{ $month['timetable'] ?? 'No timetable row' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="admin-button">Save and update timetable</button>
            <p class="text-xs text-slate-500">Rewrites the Hijri date of every timetable day from the first to the last month above. Prayer times are not touched.</p>
        </div>
    </form>
</div>

<script>
    // Show each month's length as the dates are edited, so a 28- or 31-day
    // month (a typo) is visible before saving; the server refuses it too.
    (() => {
        const inputs = [...document.querySelectorAll('[data-month-start]')];
        const cells = [...document.querySelectorAll('[data-month-length]')];
        const update = () => inputs.forEach((input, i) => {
            const next = inputs[i + 1];
            if (!next || !input.value || !next.value) {
                cells[i].textContent = next ? '—' : 'until next year';
                cells[i].className = 'whitespace-nowrap text-slate-400';
                return;
            }
            const days = Math.round((Date.parse(next.value) - Date.parse(input.value)) / 86400000);
            const ok = days === 29 || days === 30;
            cells[i].textContent = days + ' days' + (ok ? '' : ' ⚠');
            cells[i].className = 'whitespace-nowrap font-semibold ' + (ok ? 'text-emerald-700' : 'text-rose-700');
        });
        inputs.forEach((input) => input.addEventListener('input', update));
        update();
    })();
</script>
@endsection
