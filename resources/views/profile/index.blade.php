@php($title = 'My Profile')
@extends('layouts.app')

@section('content')
    <section class="site-container mx-auto px-6 py-12">
        <div class="mb-8">
            <p class="section-kicker">Account</p>
            <h1 class="section-title">My Profile & Settings</h1>
            <p class="section-copy">Manage your personal details, notification preferences, and account security.</p>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-300/30 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[340px_1fr]">

            {{-- ── Sidebar: Avatar + Info ─────────────────────────────────────────── --}}
            <aside class="space-y-6">
                <div class="glass-card p-6 text-center">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                        class="mx-auto h-24 w-24 rounded-full border-4 border-emerald-100 object-cover shadow">
                    <h2 class="mt-4 text-xl font-semibold">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    @if ($user->is_admin)
                        <span
                            class="mt-2 inline-block rounded-full bg-emerald-700 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">Admin</span>
                    @endif
                </div>

                <nav class="glass-card divide-y divide-slate-100 overflow-hidden">
                    <a href="#profile"
                        class="block px-5 py-4 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        👤 &nbsp;Personal Info
                    </a>
                    <a href="#notifications"
                        class="block px-5 py-4 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        🔔 &nbsp;Prayer Notifications
                    </a>
                    <a href="#security"
                        class="block px-5 py-4 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        🔒 &nbsp;Password & Security
                    </a>
                    <a href="#danger" class="block px-5 py-4 text-sm font-medium text-rose-600 hover:bg-rose-50 transition">
                        ⚠ &nbsp;Delete Account
                    </a>
                </nav>

                {{-- Blog shortcut --}}
                <div class="glass-card divide-y divide-slate-100 overflow-hidden">
                    <a href="{{ route('my-blog.index') }}"
                        class="flex items-center justify-between px-5 py-4 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        <span>✍ My Articles</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="h-4 w-4 text-slate-400">
                            <path fill-rule="evenodd"
                                d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="{{ route('my-blog.create') }}"
                        class="flex items-center justify-between px-5 py-4 text-sm font-medium text-emerald-700 hover:bg-emerald-50 transition">
                        <span>+ Write Article</span>
                    </a>
                    <a href="{{ route('blog.index') }}"
                        class="flex items-center justify-between px-5 py-4 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                        <span>🌐 Public Blog</span>
                    </a>
                </div>

                {{-- Admin shortcut --}}
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}"
                        class="block glass-card px-5 py-4 text-sm font-medium text-emerald-700 hover:bg-emerald-50 transition text-center">
                        ⚙ Admin Panel →
                    </a>
                @endif

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-full border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:bg-rose-100">
                        🚪 Sign Out
                    </button>
                </form>
            </aside>

            {{-- ── Main Content ───────────────────────────────────────────────────── --}}
            <div class="space-y-8">

                {{-- Personal Info --------------------------------------------------- --}}
                <section id="profile" class="glass-card p-7">
                    <h2 class="text-xl font-semibold mb-5">Personal Information</h2>
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                        class="space-y-5">
                        @csrf @method('PUT')

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="form-label" for="p-name">Full Name</label>
                                <input id="p-name" class="form-input" type="text" name="name"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div>
                                <label class="form-label">Email Address</label>
                                <input class="form-input bg-slate-50 cursor-not-allowed" type="email"
                                    value="{{ $user->email }}" disabled title="Email cannot be changed here">
                            </div>
                            <div>
                                <label class="form-label" for="p-phone">Phone (optional)</label>
                                <input id="p-phone" class="form-input" type="tel" name="phone"
                                    value="{{ old('phone', $user->phone) }}" placeholder="+1 555 0000">
                            </div>
                            <div>
                                <label class="form-label" for="p-lang">Preferred Language</label>
                                <select id="p-lang" class="form-input" name="preferred_language">
                                    <option value="en" @selected(old('preferred_language', $user->preferred_language) === 'en')>English</option>
                                    <option value="fi" @selected(old('preferred_language', $user->preferred_language) === 'fi')>Finnish / Suomi</option>
                                    <option value="ar" @selected(old('preferred_language', $user->preferred_language) === 'ar')>Arabic / العربية</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label" for="p-tz">Your Timezone</label>
                                <input id="p-tz" class="form-input" type="text" name="timezone"
                                    value="{{ old('timezone', $user->timezone) }}" placeholder="Europe/Helsinki">
                                <p class="mt-1 text-xs text-slate-500">Used to schedule browser notifications at the right
                                    local time.</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label" for="p-bio">Short Bio (optional)</label>
                                <textarea id="p-bio" class="form-input min-h-[90px]" name="bio" placeholder="A few words about yourself...">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label" for="p-avatar">Profile Photo</label>
                                <input id="p-avatar"
                                    class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800"
                                    type="file" name="avatar" accept="image/*">
                                @if ($user->avatar_path)
                                    <label class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                                        <input type="checkbox" name="remove_avatar" value="1"> Remove current photo
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-full bg-emerald-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Prayer Notifications -------------------------------------------- --}}
                <section id="notifications" class="glass-card p-7" data-notification-panel>
                    <div class="flex items-start justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-xl font-semibold">Prayer Time Notifications</h2>
                            <p class="mt-1 text-sm text-slate-500">Get browser notifications before each prayer. You can
                                choose which ones and how many minutes in advance.</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span id="notif-status-badge"
                                class="inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">Loading…</span>
                        </div>
                    </div>

                    {{-- Permission prompt ------------------------------------------ --}}
                    <div id="notif-blocked-banner" hidden
                        class="mb-5 rounded-2xl border border-amber-300/50 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                        ⚠️ Notifications are blocked by your browser. Please allow notifications in your browser settings
                        for this site, then reload the page.
                    </div>

                    <div id="notif-settings" hidden class="space-y-5">
                        {{-- Master toggle --}}
                        <label
                            class="flex cursor-pointer items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4">
                            <span class="font-medium text-slate-800">Enable prayer notifications</span>
                            <input type="checkbox" id="notif-enabled" class="sr-only" role="switch">
                            <span id="notif-toggle-track"
                                class="relative inline-flex h-6 w-11 items-center rounded-full bg-slate-200 transition">
                                <span id="notif-toggle-thumb"
                                    class="inline-block h-4 w-4 translate-x-1 rounded-full bg-white shadow transition"></span>
                            </span>
                        </label>

                        <div id="notif-detail" class="space-y-4">
                            {{-- Advance minutes --}}
                            <div>
                                <label class="form-label" for="notif-advance">Notify me before prayer by</label>
                                <select id="notif-advance" class="form-input max-w-xs">
                                    <option value="0">At prayer time</option>
                                    <option value="5">5 minutes</option>
                                    <option value="10" selected>10 minutes</option>
                                    <option value="15">15 minutes</option>
                                    <option value="20">20 minutes</option>
                                    <option value="30">30 minutes</option>
                                </select>
                            </div>

                            {{-- Prayer toggles --}}
                            <div>
                                <p class="form-label mb-3">Which prayers to notify</p>
                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach (['fajr' => 'Fajr (Dawn)', 'sunrise' => 'Sunrise (Shuruq)', 'dhuhr' => 'Dhuhr / Jumuah', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => "Isha'"] as $key => $label)
                                        <label
                                            class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 hover:border-emerald-300 transition">
                                            <input type="checkbox"
                                                class="notif-prayer-check h-4 w-4 rounded border-slate-300 text-emerald-600"
                                                data-prayer="{{ $key }}" checked>
                                            <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <button id="notif-save-btn" type="button"
                                class="rounded-full bg-emerald-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800 disabled:opacity-50"
                                disabled>
                                Save Notification Settings
                            </button>
                            <span id="notif-save-msg" class="text-sm text-emerald-700 opacity-0 transition-opacity">Saved
                                ✓</span>
                        </div>

                        <div id="notif-test-wrap" hidden class="pt-1">
                            <button id="notif-test-btn" type="button"
                                class="text-sm text-slate-500 underline underline-offset-2 hover:text-emerald-700">
                                Send a test notification
                            </button>
                        </div>
                    </div>

                    <div id="notif-unsupported" hidden
                        class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm text-slate-600">
                        Your browser does not support push notifications. Try Chrome, Firefox, Edge, or Safari on iOS 16.4+.
                    </div>
                </section>

                {{-- Password ------------------------------------------------------ --}}
                <section id="security" class="glass-card p-7">
                    <h2 class="text-xl font-semibold mb-5">Change Password</h2>
                    <form method="POST" action="{{ route('profile.password') }}" class="space-y-5 max-w-md">
                        @csrf @method('PUT')
                        <div>
                            <label class="form-label" for="cur-pw">Current Password</label>
                            <input id="cur-pw" class="form-input" type="password" name="current_password" required>
                        </div>
                        <div>
                            <label class="form-label" for="new-pw">New Password</label>
                            <input id="new-pw" class="form-input" type="password" name="password" required
                                placeholder="At least 8 characters">
                        </div>
                        <div>
                            <label class="form-label" for="new-pw2">Confirm New Password</label>
                            <input id="new-pw2" class="form-input" type="password" name="password_confirmation"
                                required>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-full bg-emerald-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                                Update Password
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Danger Zone --------------------------------------------------- --}}
                <section id="danger" class="rounded-[2rem] border border-rose-200 bg-rose-50/50 p-7">
                    <h2 class="text-xl font-semibold text-rose-800 mb-2">Delete Account</h2>
                    <p class="text-sm text-rose-700 mb-5">This will permanently remove your account and all your data. This
                        action cannot be undone.</p>
                    <details class="group">
                        <summary
                            class="cursor-pointer rounded-full border border-rose-300 bg-white px-5 py-2.5 text-sm font-medium text-rose-700 transition hover:bg-rose-50 w-fit list-none">
                            I understand — delete my account
                        </summary>
                        <div class="mt-4">
                            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4 max-w-sm">
                                @csrf @method('DELETE')
                                <div>
                                    <label class="form-label" for="del-pw">Enter your password to confirm</label>
                                    <input id="del-pw" class="form-input" type="password" name="password" required>
                                </div>
                                <button type="submit"
                                    class="rounded-full bg-rose-600 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-rose-700">
                                    Delete My Account
                                </button>
                            </form>
                        </div>
                    </details>
                </section>

            </div>{{-- /main --}}
        </div>
    </section>

    <script>
        (function() {
            // ── Notification preferences stored in localStorage (client-side) ─────────
            const STORAGE_KEY = 'mosque-notif-prefs';
            const ENDPOINT_KEY = 'mosque-notif-endpoint';

            const panel = document.querySelector('[data-notification-panel]');
            const enabledCheck = document.getElementById('notif-enabled');
            const toggleTrack = document.getElementById('notif-toggle-track');
            const toggleThumb = document.getElementById('notif-toggle-thumb');
            const advanceSelect = document.getElementById('notif-advance');
            const prayerChecks = [...document.querySelectorAll('.notif-prayer-check')];
            const saveBtn = document.getElementById('notif-save-btn');
            const saveMsg = document.getElementById('notif-save-msg');
            const statusBadge = document.getElementById('notif-status-badge');
            const blockedBanner = document.getElementById('notif-blocked-banner');
            const settingsDiv = document.getElementById('notif-settings');
            const unsupportedDiv = document.getElementById('notif-unsupported');
            const notifDetail = document.getElementById('notif-detail');
            const testWrap = document.getElementById('notif-test-wrap');
            const testBtn = document.getElementById('notif-test-btn');

            if (!panel) return;

            // ── Check browser support ─────────────────────────────────────────────────
            if (!('Notification' in window) || !('serviceWorker' in navigator)) {
                settingsDiv.hidden = true;
                unsupportedDiv.hidden = false;
                statusBadge.textContent = 'Unsupported';
                return;
            }

            // ── Load saved prefs ──────────────────────────────────────────────────────
            let prefs = {
                enabled: false,
                advance_minutes: 10,
                prayers: {
                    fajr: true,
                    sunrise: false,
                    dhuhr: true,
                    asr: true,
                    maghrib: true,
                    isha: true
                }
            };

            try {
                const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
                if (saved) prefs = Object.assign(prefs, saved);
            } catch (e) {}

            // ── Reflect permission state ──────────────────────────────────────────────
            const permission = Notification.permission;

            if (permission === 'denied') {
                blockedBanner.hidden = false;
                settingsDiv.hidden = false;
                statusBadge.textContent = 'Blocked';
                statusBadge.className =
                    'inline-block rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-600';
            } else {
                settingsDiv.hidden = false;

                if (permission === 'granted' && prefs.enabled) {
                    setStatus('Active', 'emerald');
                } else {
                    setStatus('Off', 'slate');
                }
            }

            // ── Populate UI ───────────────────────────────────────────────────────────
            setToggle(prefs.enabled && permission === 'granted');
            advanceSelect.value = String(prefs.advance_minutes);
            prayerChecks.forEach(c => {
                c.checked = prefs.prayers[c.dataset.prayer] !== false;
            });
            notifDetail.style.display = prefs.enabled && permission === 'granted' ? '' : 'none';
            testWrap.hidden = !(prefs.enabled && permission === 'granted');

            // ── Toggle event ─────────────────────────────────────────────────────────
            enabledCheck.addEventListener('change', async () => {
                if (enabledCheck.checked) {
                    if (permission !== 'granted') {
                        const result = await Notification.requestPermission();

                        if (result !== 'granted') {
                            enabledCheck.checked = false;
                            setToggle(false);
                            if (result === 'denied') {
                                blockedBanner.hidden = false;
                                setStatus('Blocked', 'rose');
                            }
                            return;
                        }
                    }

                    setToggle(true);
                    notifDetail.style.display = '';
                    testWrap.hidden = false;
                    setStatus('Active', 'emerald');
                } else {
                    setToggle(false);
                    notifDetail.style.display = 'none';
                    testWrap.hidden = true;
                    setStatus('Off', 'slate');
                }

                saveBtn.disabled = false;
            });

            // ── Any setting change enables save btn ──────────────────────────────────
            [advanceSelect, ...prayerChecks].forEach(el => {
                el.addEventListener('change', () => {
                    saveBtn.disabled = false;
                });
            });

            // ── Save preferences ──────────────────────────────────────────────────────
            saveBtn.addEventListener('click', async () => {
                prefs.enabled = enabledCheck.checked;
                prefs.advance_minutes = parseInt(advanceSelect.value, 10);
                prefs.prayers = {};
                prayerChecks.forEach(c => {
                    prefs.prayers[c.dataset.prayer] = c.checked;
                });

                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
                } catch (e) {}

                // Persist to server (best-effort)
                try {
                    await fetch('{{ route('profile.notifications') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ?.content || '',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            enabled: prefs.enabled,
                            advance_minutes: prefs.advance_minutes,
                            prayers: prefs.prayers,
                        }),
                    });
                } catch (e) {}

                // Schedule next-day notifications via SW
                scheduleNotifications(prefs);

                saveBtn.disabled = true;
                saveMsg.style.opacity = '1';
                setTimeout(() => {
                    saveMsg.style.opacity = '0';
                }, 2500);
            });

            // ── Test notification ─────────────────────────────────────────────────────
            testBtn?.addEventListener('click', () => {
                if (Notification.permission !== 'granted') return;
                navigator.serviceWorker.ready.then(reg => {
                    reg.showNotification('🕌 Prayer Time Reminder', {
                        body: 'Test notification — Asr prayer begins in 10 minutes.',
                        icon: '/branding/mosque-logo.png',
                        badge: '/branding/mosque-logo.png',
                        tag: 'prayer-test',
                        data: {
                            url: window.location.origin
                        },
                    });
                });
            });

            // ── Helpers ───────────────────────────────────────────────────────────────
            function setToggle(on) {
                enabledCheck.checked = on;
                if (on) {
                    toggleTrack.classList.remove('bg-slate-200');
                    toggleTrack.classList.add('bg-emerald-500');
                    toggleThumb.classList.remove('translate-x-1');
                    toggleThumb.classList.add('translate-x-6');
                } else {
                    toggleTrack.classList.add('bg-slate-200');
                    toggleTrack.classList.remove('bg-emerald-500');
                    toggleThumb.classList.add('translate-x-1');
                    toggleThumb.classList.remove('translate-x-6');
                }
            }

            function setStatus(label, color) {
                const colorMap = {
                    emerald: 'bg-emerald-100 text-emerald-700',
                    slate: 'bg-slate-100 text-slate-500',
                    rose: 'bg-rose-100 text-rose-600',
                };
                statusBadge.textContent = label;
                statusBadge.className =
                    `inline-block rounded-full px-3 py-1 text-xs font-semibold ${colorMap[color] || colorMap.slate}`;
            }

            // ── Schedule notifications via SW ─────────────────────────────────────────
            async function scheduleNotifications(prefs) {
                if (!prefs.enabled || Notification.permission !== 'granted') return;
                const reg = await navigator.serviceWorker.ready;
                reg.active?.postMessage({
                    type: 'SCHEDULE_PRAYERS',
                    prefs
                });
            }
        })();
    </script>
@endsection
