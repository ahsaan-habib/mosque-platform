@php($title = 'Push Notifications')
@extends('admin.layouts.app')

@section('content')
@php($tz = config('mosque.timezone'))
<div class="space-y-8">
    <div class="admin-header">
        <div>
            <p class="section-kicker">Prayer reminders</p>
            <h1 class="section-title">Push Notifications</h1>
            <p class="section-copy">Whether reminders are going out, who has switched them on, and how many have been sent.</p>
        </div>
    </div>

    {{-- Health ---------------------------------------------------------------- --}}
    <div class="grid gap-4 md:grid-cols-3">
        <div class="glass-card p-5 {{ $health['configured'] ? '' : 'border border-rose-300/60 bg-rose-50/40' }}">
            <p class="text-sm text-slate-500">Push keys (VAPID)</p>
            <p class="mt-2 text-xl font-semibold {{ $health['configured'] ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ $health['configured'] ? '✓ Configured' : '✗ Missing' }}
            </p>
            @unless ($health['configured'])
                <p class="mt-2 text-xs text-slate-500">Run <code>php artisan push:vapid-keys --write</code> on the server.</p>
            @endunless
        </div>

        <div class="glass-card p-5 {{ $health['schedulerRunning'] ? '' : 'border border-rose-300/60 bg-rose-50/40' }}">
            <p class="text-sm text-slate-500">Cron (reminder scheduler)</p>
            <p class="mt-2 text-xl font-semibold {{ $health['schedulerRunning'] ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ $health['schedulerRunning'] ? '✓ Running' : '✗ Not running' }}
            </p>
            <p class="mt-2 text-xs text-slate-500">
                @if ($health['lastRun'])
                    Last run {{ $health['lastRun']->setTimezone($tz)->format('d M Y H:i') }} ({{ $health['lastRun']->diffForHumans() }})
                @else
                    No run recorded yet. Check the every-minute <code>schedule:run</code> cron job in hPanel.
                @endif
            </p>
        </div>

        <div class="glass-card p-5">
            <p class="text-sm text-slate-500">Last reminder delivered</p>
            <p class="mt-2 text-xl font-semibold text-slate-700">
                {{ $health['lastDelivery'] ? $health['lastDelivery']->setTimezone($tz)->format('d M Y H:i') : '—' }}
            </p>
            @if ($health['lastDelivery'])
                <p class="mt-2 text-xs text-slate-500">{{ $health['lastDelivery']->diffForHumans() }}</p>
            @endif
        </div>
    </div>

    {{-- Subscribers ----------------------------------------------------------- --}}
    <div>
        <h2 class="mb-4 text-lg font-semibold text-slate-700">Subscribers</h2>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            @foreach ([
                'Devices subscribed' => $subscribers['total'],
                'Signed-in members' => $subscribers['signedIn'],
                'Guests' => $subscribers['guests'],
                'Reached this week' => $subscribers['reachedThisWeek'],
                'New (30 days)' => $subscribers['newThisMonth'],
                'Failing' => $subscribers['failing'],
            ] as $label => $value)
                <div class="glass-card p-5">
                    <p class="text-xs text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-semibold {{ $label === 'Failing' && $value > 0 ? 'text-amber-600' : 'text-emerald-700' }}">{{ $value }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-3 text-xs text-slate-500">One subscription is one browser on one device. "Failing" devices are retried and removed after {{ config('push.max_failures') }} failed sends in a row.</p>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="glass-card p-5">
            <h3 class="font-semibold text-slate-700">Browser</h3>
            <dl class="mt-3 space-y-2 text-sm">
                @forelse ($byBrowser as $browser => $count)
                    <div class="flex justify-between gap-4"><dt class="text-slate-600">{{ $browser }}</dt><dd class="font-semibold">{{ $count }}</dd></div>
                @empty
                    <p class="text-slate-500">No subscribers yet.</p>
                @endforelse
            </dl>
        </div>

        <div class="glass-card p-5">
            <h3 class="font-semibold text-slate-700">Reminders wanted per prayer</h3>
            <dl class="mt-3 space-y-2 text-sm">
                @foreach ($byPrayer as $prayer => $count)
                    <div class="flex justify-between gap-4"><dt class="text-slate-600">{{ __('ui.prayer.'.$prayer) }}</dt><dd class="font-semibold">{{ $count }}</dd></div>
                @endforeach
            </dl>
        </div>

        <div class="glass-card p-5">
            <h3 class="font-semibold text-slate-700">Notice chosen</h3>
            <dl class="mt-3 space-y-2 text-sm">
                @forelse ($byAdvance as $minutes => $count)
                    <div class="flex justify-between gap-4"><dt class="text-slate-600">{{ $minutes === 0 ? 'At prayer time' : $minutes.' min before' }}</dt><dd class="font-semibold">{{ $count }}</dd></div>
                @empty
                    <p class="text-slate-500">No subscribers yet.</p>
                @endforelse
            </dl>
        </div>
    </div>

    {{-- Send history ---------------------------------------------------------- --}}
    <div>
        <h2 class="mb-4 text-lg font-semibold text-slate-700">Sent pushes</h2>

        @if (! $health['statsTableReady'])
            <div class="rounded-2xl border border-amber-300/50 bg-amber-50/60 px-6 py-4 text-sm text-amber-800">
                The send history table does not exist yet. Run <code>php artisan migrate --force</code> on the server.
            </div>
        @else
            <div class="grid grid-cols-3 gap-4">
                <div class="glass-card p-5">
                    <p class="text-xs text-slate-500">Delivered (all time)</p>
                    <p class="mt-2 text-3xl font-semibold text-emerald-700">{{ number_format($totals->sent) }}</p>
                </div>
                <div class="glass-card p-5">
                    <p class="text-xs text-slate-500">Failed, retried</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-600">{{ number_format($totals->failed) }}</p>
                </div>
                <div class="glass-card p-5">
                    <p class="text-xs text-slate-500">Devices unsubscribed</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-600">{{ number_format($totals->removed) }}</p>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                @if ($totals->since)
                    Counted since {{ \Illuminate\Support\Carbon::parse($totals->since)->format('d M Y') }}. Test pushes sent from the website are included.
                @else
                    Nothing counted yet: the history starts with the first push sent after this update.
                @endif
            </p>

            @if ($daily->isNotEmpty())
                <div class="admin-table-wrap mt-4">
                    <table class="admin-table">
                        <thead><tr><th>Day</th><th>Delivered</th><th>Failed</th><th>Unsubscribed</th></tr></thead>
                        <tbody>
                            @foreach ($daily as $day)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($day->date)->format('D d M Y') }}</td>
                                    <td>{{ $day->sent }}</td>
                                    <td>{{ $day->failed }}</td>
                                    <td>{{ $day->removed }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>

    {{-- Last week, per prayer ------------------------------------------------- --}}
    <div>
        <h2 class="mb-1 text-lg font-semibold text-slate-700">Reminders due in the last 7 days</h2>
        <p class="mb-4 text-xs text-slate-500">How many devices each prayer's reminder was sent to. Kept for one week only.</p>

        @if ($recentReminders->isEmpty())
            <div class="glass-card p-6 text-sm text-slate-500">No reminders were due in the last 7 days.</div>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            @foreach (array_keys($byPrayer) as $prayer)
                                <th>{{ __('ui.prayer.'.$prayer) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentReminders as $date => $counts)
                            <tr>
                                <td class="whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($date)->format('D d M') }}</td>
                                @foreach (array_keys($byPrayer) as $prayer)
                                    <td>{{ $counts[$prayer] ?? '—' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
