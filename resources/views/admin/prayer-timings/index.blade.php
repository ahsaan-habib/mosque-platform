@php($title = 'Prayer Timings')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer Timings</p>
            <h1 class="section-title">Manage yearly prayer calendar</h1>
            <p class="mt-2 text-sm text-slate-600">Generate the full yearly timetable, store Hijri dates for every day, and update whole ranges without editing one row at a time.</p>
        </div>
        <div class="flex flex-wrap gap-3 prayer-actions">
            <a href="{{ route('admin.prayer-timings.template') }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Excel Template</a>
            <a href="{{ route('admin.prayer-timings.export') }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Export Timings</a>
            <a href="{{ route('admin.prayer-posters.index') }}" class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Poster Generator</a>
            <a href="{{ route('admin.prayer-timings.create') }}" class="admin-button">New day</a>
        </div>
    </div>

    <div class="prayer-admin-layout">
        <div class="prayer-admin-sidebar space-y-6">
        <section class="prayer-panel">
            <div class="mb-4">
                <p class="section-kicker">Yearly Generator</p>
                <h2 class="section-title text-2xl">Generate a full year of prayer times</h2>
                <p class="mt-2 text-sm text-slate-600">Start from the mosque defaults in your .env, then regenerate whenever the mosque wants different calculation settings or minute offsets.</p>
            </div>

            <form method="POST" action="{{ route('admin.prayer-timings.generate-year') }}" class="admin-form-grid prayer-compact-grid">
                @csrf
                <div>
                    <label class="form-label prayer-label-with-tip">Year <span class="prayer-tip" title="Generate or replace the selected Gregorian year.">?</span></label>
                    <input class="form-input" type="number" min="2020" max="2100" name="year" value="{{ $generatorDefaults['year'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Timezone <span class="prayer-tip" title="IANA timezone of the mosque, e.g. Europe/London.">?</span></label>
                    <input class="form-input" name="timezone" value="{{ $generatorDefaults['timezone'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Latitude <span class="prayer-tip" title="Mosque latitude used for yearly calculation (MOSQUE_LATITUDE).">?</span></label>
                    <input class="form-input" name="latitude" value="{{ $generatorDefaults['latitude'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Longitude <span class="prayer-tip" title="Mosque longitude used for yearly calculation (MOSQUE_LONGITUDE).">?</span></label>
                    <input class="form-input" name="longitude" value="{{ $generatorDefaults['longitude'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Fajr Angle <span class="prayer-tip" title="Solar angle used for calculating Fajr.">?</span></label>
                    <input class="form-input" type="number" step="0.1" name="fajr_angle" value="{{ $generatorDefaults['fajr_angle'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Isha Angle <span class="prayer-tip" title="Solar angle used for calculating Isha.">?</span></label>
                    <input class="form-input" type="number" step="0.1" name="isha_angle" value="{{ $generatorDefaults['isha_angle'] }}" required>
                </div>
                <div>
                    <label class="form-label prayer-label-with-tip">Asr Method <span class="prayer-tip" title="Choose standard or Hanafi shadow method for Asr.">?</span></label>
                    <select class="form-input" name="asr_method">
                        <option value="standard" @selected($generatorDefaults['asr_method'] === 'standard')>Standard</option>
                        <option value="hanafi" @selected($generatorDefaults['asr_method'] === 'hanafi')>Hanafi</option>
                    </select>
                </div>
                <div class="flex items-end prayer-checkbox-wrap">
                    <label class="inline-flex items-center gap-3 text-sm text-slate-700">
                        <input type="checkbox" name="preserve_manual_overrides" value="1" checked>
                        Preserve manually edited days
                    </label>
                </div>
                <div><label class="form-label prayer-label-with-tip">Fajr Offset <span class="prayer-tip" title="Add or subtract minutes after calculation, for example 5 or -2.">?</span></label><input class="form-input" type="number" name="offsets[fajr]" value="{{ $generatorDefaults['offsets']['fajr'] }}"></div>
                <div><label class="form-label prayer-label-with-tip">Sunrise Offset <span class="prayer-tip" title="Optional minute adjustment for sunrise.">?</span></label><input class="form-input" type="number" name="offsets[sunrise]" value="{{ $generatorDefaults['offsets']['sunrise'] }}"></div>
                <div><label class="form-label prayer-label-with-tip">Dhuhr Offset <span class="prayer-tip" title="Optional minute adjustment for Dhuhr.">?</span></label><input class="form-input" type="number" name="offsets[dhuhr]" value="{{ $generatorDefaults['offsets']['dhuhr'] }}"></div>
                <div><label class="form-label prayer-label-with-tip">Asr Offset <span class="prayer-tip" title="Optional minute adjustment for Asr.">?</span></label><input class="form-input" type="number" name="offsets[asr]" value="{{ $generatorDefaults['offsets']['asr'] }}"></div>
                <div><label class="form-label prayer-label-with-tip">Maghrib Offset <span class="prayer-tip" title="Optional minute adjustment for Maghrib.">?</span></label><input class="form-input" type="number" name="offsets[maghrib]" value="{{ $generatorDefaults['offsets']['maghrib'] }}"></div>
                <div><label class="form-label prayer-label-with-tip">Isha Offset <span class="prayer-tip" title="Optional minute adjustment for Isha.">?</span></label><input class="form-input" type="number" name="offsets[isha]" value="{{ $generatorDefaults['offsets']['isha'] }}"></div>
                <div class="md:col-span-2 flex gap-3">
                    <button class="admin-button">Generate full year</button>
                </div>
            </form>
        </section>

        <section class="prayer-panel">
            <div class="mb-4">
                <p class="section-kicker">Bulk Update</p>
                <h2 class="section-title text-2xl">Adjust a whole date range at once</h2>
                <p class="mt-2 text-sm text-slate-600">Shift all prayer times by minutes or set exact times and notes for a custom range. On Fridays, changing Dhuhr will also update Jumuah unless you explicitly set a custom Jumuah time.</p>
            </div>

            <form method="POST" action="{{ route('admin.prayer-timings.bulk-update') }}" class="space-y-5">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div><label class="form-label prayer-label-with-tip">Start Date <span class="prayer-tip" title="First day that should receive this bulk change.">?</span></label><input class="form-input" type="date" name="start_date" value="{{ $selectedDate->startOfMonth()->format('Y-m-d') }}" required></div>
                    <div><label class="form-label prayer-label-with-tip">End Date <span class="prayer-tip" title="Last day included in this bulk change.">?</span></label><input class="form-input" type="date" name="end_date" value="{{ $selectedDate->endOfMonth()->format('Y-m-d') }}" required></div>
                </div>

                <div>
                    <label class="form-label prayer-label-with-tip">Update Mode <span class="prayer-tip" title="Shift adds minutes to existing times. Set replaces times with exact values.">?</span></label>
                    <select class="form-input" name="update_mode">
                        <option value="shift">Shift by minutes</option>
                        <option value="set">Set exact time</option>
                    </select>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach (['fajr' => 'Fajr', 'sunrise' => 'Sunrise', 'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha'] as $field => $label)
                        <div class="rounded-2xl border border-slate-200 p-4 prayer-mini-card">
                            <p class="mb-3 text-sm font-semibold text-slate-800">{{ $label }}</p>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div><label class="form-label prayer-label-with-tip">Shift <span class="prayer-tip" title="Minutes to add or subtract from the current stored time.">?</span></label><input class="form-input" type="number" name="shift[{{ $field }}]" placeholder="+5 / -3"></div>
                                <div><label class="form-label prayer-label-with-tip">Set Time <span class="prayer-tip" title="Exact replacement time used when Update Mode is set to exact time.">?</span></label><input class="form-input" type="time" name="set[{{ $field }}]"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach (['day_label' => 'Day Label', 'hijri_label' => 'Hijri Label Override', 'special_label' => 'Special Label', 'jumuah' => 'Jumuah', 'notes' => 'Notes'] as $field => $label)
                        <div class="rounded-2xl border border-slate-200 p-4 prayer-mini-card">
                            <label class="mb-3 inline-flex items-center gap-3 text-sm font-medium text-slate-800">
                                <input type="checkbox" name="apply[{{ $field }}]" value="1">
                                Apply {{ $label }}
                            </label>
                            @if ($field === 'notes')
                                <textarea class="form-input min-h-24" name="{{ $field }}"></textarea>
                            @elseif ($field === 'jumuah')
                                <input class="form-input" type="time" name="{{ $field }}">
                            @else
                                <input class="form-input" name="{{ $field }}">
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Iqama for the whole range. A fixed time here is stored on every
                     day in the range, so it wins over the minute offsets — that is
                     how "Isha at 18:15 all winter" is set. Clearing puts the range
                     back on the offsets. --}}
                <div>
                    <p class="mb-1 text-sm font-semibold text-slate-800">Iqama</p>
                    <p class="mb-3 text-sm text-slate-600">
                        Default is minutes after azan ({{ collect(\App\Models\PrayerTiming::IQAMA_PRAYERS)
                            ->map(fn ($p) => ucfirst($p) . ' +' . (int) config("mosque.iqama.$p.offset"))
                            ->implode(', ') }}).
                        Set a fixed time to use it on every day in the range, for example Isha 18:15 from 1 November to 31 March.
                        Days whose azan is later than the fixed time keep the default.
                    </p>
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach (\App\Models\PrayerTiming::IQAMA_PRAYERS as $iqamaPrayer)
                            <div class="rounded-2xl border border-slate-200 p-4 prayer-mini-card">
                                <p class="mb-3 text-sm font-semibold text-slate-800">Iqama — {{ ucfirst($iqamaPrayer) }}</p>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div><label class="form-label prayer-label-with-tip">Fixed Time <span class="prayer-tip" title="The congregation time for every day in the range, regardless of the azan time.">?</span></label><input class="form-input" type="time" name="iqama_set[{{ $iqamaPrayer }}]"></div>
                                    <label class="mt-7 inline-flex items-center gap-3 text-sm text-slate-700">
                                        <input type="checkbox" name="iqama_clear[{{ $iqamaPrayer }}]" value="1">
                                        Reset to default
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <label class="inline-flex items-center gap-3 text-sm text-slate-700">
                    <input type="checkbox" name="mark_as_manual_override" value="1" checked>
                    Mark updated rows as manual overrides
                </label>

                <div><button class="admin-button">Run bulk update</button></div>
            </form>
        </section>
        <section class="prayer-panel">
            <div class="mb-4">
                <p class="section-kicker">Bulk Hijri Tools</p>
                <h2 class="section-title text-2xl">Fill or shift Hijri dates for a whole range</h2>
                <p class="mt-2 text-sm text-slate-600">Start from one Hijri date to fill the range automatically, or shift all Hijri dates forward or backward when moon-sighting corrections are needed. Shift mode also syncs the previous and next month so month boundaries stay aligned.</p>
            </div>

            <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50/80 p-4 text-sm text-amber-950">
                <p class="font-semibold">How shift works</p>
                <p class="mt-2">`Start Date` is the anchor day. The stored Hijri date on that day is moved by the number in `Shift Days`, then the calendar is rebuilt in sequence around it.</p>
                <p class="mt-2">`+1` means one Hijri day later. `-1` means one Hijri day earlier.</p>
                <p class="mt-2">For a full monthly correction, select the first and last Gregorian day of that month. Shift mode will also sync the previous and next month so the boundary dates remain continuous.</p>
                <p class="mt-2">If the anchor day has no saved Hijri date yet, the system falls back to the generated Hijri date for that Gregorian day.</p>
            </div>

            <form method="POST" action="{{ route('admin.prayer-timings.bulk-hijri-update') }}" class="space-y-5">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div><label class="form-label prayer-label-with-tip">Start Date <span class="prayer-tip" title="First Gregorian day that should be updated.">?</span></label><input class="form-input" type="date" name="start_date" value="{{ $selectedDate->startOfMonth()->format('Y-m-d') }}" required></div>
                    <div><label class="form-label prayer-label-with-tip">End Date <span class="prayer-tip" title="Last Gregorian day included in the Hijri update.">?</span></label><input class="form-input" type="date" name="end_date" value="{{ $selectedDate->endOfMonth()->format('Y-m-d') }}" required></div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="form-label prayer-label-with-tip">Mode <span class="prayer-tip" title="Fill builds the full range from one starting Hijri date. Shift moves existing Hijri dates by a number of days.">?</span></label>
                        <select class="form-input" name="mode">
                            <option value="fill">Fill from starting Hijri date</option>
                            <option value="shift">Shift existing Hijri dates</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label prayer-label-with-tip">Shift Days <span class="prayer-tip" title="Used only in shift mode. Example: +1 moves all Hijri dates one day forward, -1 moves them backward.">?</span></label>
                        <input class="form-input" type="number" name="shift_days" value="{{ old('shift_days', 1) }}" placeholder="+1 / -1">
                        <p class="mt-2 text-xs text-slate-500">Use this only with `Shift existing Hijri dates` mode.</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 p-4 prayer-mini-card">
                    <p class="mb-3 text-sm font-semibold text-slate-800">Starting Hijri date for fill mode</p>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <input class="form-input" type="number" min="1" max="3000" name="fill[hijri_year]" placeholder="Hijri year">
                        <input class="form-input" type="number" min="1" max="12" name="fill[hijri_month]" placeholder="Hijri month number">
                        <input class="form-input" type="number" min="1" max="30" name="fill[hijri_day]" placeholder="Hijri day">
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="form-label prayer-label-with-tip">Month Names <span class="prayer-tip" title="Default uses the built-in names. Custom lets the admin paste 12 names in order, one per line or comma separated.">?</span></label>
                        <select class="form-input" name="month_name_mode">
                            <option value="default">Use default month names</option>
                            <option value="custom">Use custom month names</option>
                        </select>
                    </div>
                    <label class="mt-8 inline-flex items-center gap-3 text-sm text-slate-700">
                        <input type="checkbox" name="apply_hijri_label" value="1" checked>
                        Rewrite Hijri label automatically
                    </label>
                </div>

                <div>
                    <label class="form-label prayer-label-with-tip">Custom Month Names <span class="prayer-tip" title="Optional. Add 12 names in order from Muharram to Dhul Hijjah, one per line or separated by commas.">?</span></label>
                    <textarea class="form-input min-h-32" name="custom_month_names" placeholder="Muharram
Safar
Rabi al-Awwal
Rabi al-Thani
Jumada al-Ula
Jumada al-Akhirah
Rajab
Shaaban
Ramadan
Shawwal
Dhul Qadah
Dhul Hijjah"></textarea>
                </div>

                <div>
                    <label class="form-label prayer-label-with-tip">Hijri Label Template <span class="prayer-tip" title="Leave blank to use the default label. Available placeholders: {day}, {month}, {month_name}, {year}, {gregorian_date}.">?</span></label>
                    <input class="form-input" name="label_template" value="{day} {month_name} {year} AH">
                </div>

                <label class="inline-flex items-center gap-3 text-sm text-slate-700">
                    <input type="checkbox" name="mark_as_manual_override" value="1" checked>
                    Mark updated rows as manual overrides
                </label>

                <div><button class="admin-button">Run Hijri bulk update</button></div>
            </form>
        </section>
        <section class="prayer-panel">
            <div class="mb-4">
                <p class="section-kicker">Import</p>
                <h2 class="section-title text-2xl">Excel import for external edits</h2>
                <p class="mt-2 text-sm text-slate-600">Useful when the mosque already maintains a spreadsheet and wants to push many changes in one upload.</p>
            </div>

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.prayer-timings.import') }}" class="grid gap-4">
                @csrf
                <input type="file" name="timings_file" class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" accept=".xlsx,.xls,.csv" required>
                <button class="admin-button">Bulk Import</button>
            </form>
        </section>
        </div>

        <section class="prayer-panel prayer-month-panel">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="section-kicker">Month View</p>
                    <h2 class="section-title text-2xl">{{ $selectedDate->format('F Y') }} quick editor</h2>
                    <p class="mt-2 text-sm text-slate-600">Edit a whole month from one table. Saving this form marks the rows as manual overrides.</p>
                </div>

                <form method="GET" action="{{ route('admin.prayer-timings.index') }}" class="flex flex-wrap gap-3">
                    <select class="form-input min-w-40" name="year">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((int) $year === $selectedYear)>{{ $year }}</option>
                        @endforeach
                    </select>
                    <select class="form-input min-w-40" name="month">
                        @foreach (range(1, 12) as $month)
                            <option value="{{ $month }}" @selected($month === $selectedMonth)>{{ \Illuminate\Support\Carbon::create(null, $month, 1)->format('F') }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Open Month</button>
                </form>
            </div>

            <form method="POST" action="{{ route('admin.prayer-timings.month-update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="year" value="{{ $selectedYear }}">
                <input type="hidden" name="month" value="{{ $selectedMonth }}">

                <div class="prayer-month-table-wrap">
                    <table class="admin-table prayer-month-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Hijri</th>
                                @foreach (['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha', 'Jumuah'] as $prayerHeading)
                                    <th>
                                        {{ $prayerHeading }}
                                        <span class="block text-[0.68rem] font-normal normal-case tracking-normal text-slate-400">Azan / Iqama</span>
                                    </th>
                                @endforeach
                                <th>Special</th>
                                <th>Manual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($monthTimings as $timing)
                                <tr>
                                    <td class="min-w-52">
                                        <p class="font-semibold text-slate-800">{{ $timing->date->format('d M Y') }}</p>
                                        <p class="mt-1 text-xs text-slate-500">Gregorian label shown in posters and tables.</p>
                                        <input class="form-input mt-3" name="rows[{{ $timing->id }}][day_label]" value="{{ old("rows.$timing->id.day_label", $timing->dayDisplay()) }}" placeholder="Day label">
                                    </td>
                                    <td class="min-w-60">
                                        <div class="grid gap-3">
                                            <div class="grid grid-cols-3 gap-2">
                                                <input class="form-input" type="number" min="1" max="3000" name="rows[{{ $timing->id }}][hijri_year]" value="{{ old("rows.$timing->id.hijri_year", $timing->hijri_year) }}" placeholder="Year">
                                                <input class="form-input" type="number" min="1" max="12" name="rows[{{ $timing->id }}][hijri_month]" value="{{ old("rows.$timing->id.hijri_month", $timing->hijri_month) }}" placeholder="Month">
                                                <input class="form-input" type="number" min="1" max="30" name="rows[{{ $timing->id }}][hijri_day]" value="{{ old("rows.$timing->id.hijri_day", $timing->hijri_day) }}" placeholder="Day">
                                            </div>
                                            <input class="form-input" name="rows[{{ $timing->id }}][hijri_month_name]" value="{{ old("rows.$timing->id.hijri_month_name", $timing->hijri_month_name) }}" placeholder="Hijri month name">
                                            <input class="form-input" name="rows[{{ $timing->id }}][hijri_label]" value="{{ old("rows.$timing->id.hijri_label", $timing->hijri_label) }}" placeholder="Optional Hijri label override">
                                            <p class="text-xs text-slate-500">Saved display: {{ $timing->hijriDisplay() ?: 'No Hijri label yet' }}</p>
                                        </div>
                                    </td>
                                    {{-- Azan above, iqama below, in one cell per prayer. Six more
                                         columns would push the month off the side of the screen, and
                                         a congregation time belongs next to the call it follows. --}}
                                    @foreach (['fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha', 'jumuah'] as $field)
                                        @php($isJumuah = $field === 'jumuah')
                                        <td>
                                            <input class="form-input min-w-28" type="time"
                                                name="rows[{{ $timing->id }}][{{ $field }}]"
                                                value="{{ old("rows.$timing->id.$field", $timing->{$field} ? substr((string) $timing->{$field}, 0, 5) : '') }}"
                                                @if (! $isJumuah) required @endif>

                                            @if (in_array($field, \App\Models\PrayerTiming::IQAMA_PRAYERS, true))
                                                @php($autoIqama = \App\Models\PrayerTiming::deriveIqama($timing->{$field}, $field))
                                                <input class="form-input min-w-28 mt-2" type="time"
                                                    name="rows[{{ $timing->id }}][iqama_{{ $field }}]"
                                                    value="{{ old("rows.$timing->id.iqama_$field", $timing->explicitIqamaFor($field)) }}">
                                                {{-- Empty means "follow the rule", so the rule's answer is
                                                     shown rather than pre-filled: typing the derived value
                                                     into the box would freeze it against later changes. --}}
                                                <p class="mt-1 text-[0.68rem] leading-tight {{ $timing->hasExplicitIqamaFor($field) ? 'text-amber-700' : 'text-slate-400' }}">
                                                    @if ($timing->hasExplicitIqamaFor($field))
                                                        Set by hand · auto is {{ $autoIqama ?: '—' }}
                                                    @else
                                                        Auto {{ $autoIqama ?: '—' }}
                                                    @endif
                                                </p>
                                            @else
                                                <p class="mt-2 text-[0.68rem] leading-tight text-slate-400">No congregation</p>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td>
                                        <div class="grid min-w-44 gap-3">
                                            <input class="form-input" name="rows[{{ $timing->id }}][special_label]" value="{{ old("rows.$timing->id.special_label", $timing->special_label) }}" placeholder="Special">
                                            <textarea class="form-input min-h-24" name="rows[{{ $timing->id }}][notes]" placeholder="Notes">{{ old("rows.$timing->id.notes", $timing->notes) }}</textarea>
                                        </div>
                                    </td>
                                    <td class="text-center text-sm {{ $timing->is_manual_override ? 'text-amber-700' : 'text-emerald-700' }}">
                                        {{ $timing->is_manual_override ? 'Manual' : 'Generated' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="py-10 text-center text-slate-500">No prayer timings found for this month. Generate the year first or import data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($monthTimings->isNotEmpty())
                    <div class="flex gap-3">
                        <button class="admin-button">Save month changes</button>
                    </div>
                @endif
            </form>
        </section>
    </div>
@endsection
