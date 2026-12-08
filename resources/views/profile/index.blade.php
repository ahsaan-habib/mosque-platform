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
                        ⚠️ Notifications are blocked by your browser. Only you can switch them back on:
                        <ol id="notif-blocked-steps" style="margin-top:.5rem;list-style:decimal;padding-left:1.25rem;display:grid;gap:.25rem"></ol>
                    </div>

                    {{-- A checkout that is not configured is a sentence, not a broken button. --}}
                    <div id="notif-unconfigured-banner" hidden
                        class="mb-5 rounded-2xl border border-slate-300/60 bg-slate-50 px-5 py-4 text-sm text-slate-700">
                        Prayer reminders are not set up on this server yet. An administrator needs to generate a push key
                        pair (<code class="rounded bg-slate-200 px-1.5 py-0.5 text-xs">php artisan push:vapid-keys --write</code>).
                    </div>

                    {{-- Push needs a secure context, exactly like the clipboard does. --}}
                    <div id="notif-insecure-banner" hidden
                        class="mb-5 rounded-2xl border border-slate-300/60 bg-slate-50 px-5 py-4 text-sm text-slate-700">
                        Notifications need a secure connection. Open this site over <strong>https://</strong> to turn
                        prayer reminders on.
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
                                    @foreach ((array) config('push.advance_choices') as $minutes)
                                        <option value="{{ $minutes }}" @selected($minutes === (int) config('push.default_advance_minutes'))>
                                            {{ $minutes === 0 ? 'At prayer time' : $minutes . ' minutes' }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-xs text-slate-500">Reminders are sent by the masjid server, so they
                                    arrive even when this site is closed.</p>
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
                        <span id="notif-unsupported-text">Your browser does not support push notifications. Try Chrome, Firefox, Edge, or Safari on iOS 16.4+.</span>
                        <ol id="notif-install-steps" hidden style="margin-top:.5rem;list-style:decimal;padding-left:1.25rem;display:grid;gap:.25rem"></ol>
                    </div>

                    {{-- Not the same thing as an old browser, and it must not say
                         so: this is our script failing to arrive, which is a
                         deployment fault and needs an admin, not a new phone. --}}
                    <div id="notif-script-missing" hidden
                        class="rounded-2xl border border-amber-300/50 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                        Prayer reminders could not load on this page. This is a problem with the site, not with your
                        browser — please let the masjid know.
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
            // The panel drives App\Push through window.MosquePush; it holds no
            // scheduling of its own. A browser cannot decide when a prayer is —
            // the masjid's timetable can, and it is on the server.
            var panel = document.querySelector('[data-notification-panel]');
            if (!panel) return;

            var enabledCheck   = document.getElementById('notif-enabled');
            var toggleTrack    = document.getElementById('notif-toggle-track');
            var toggleThumb    = document.getElementById('notif-toggle-thumb');
            var advanceSelect  = document.getElementById('notif-advance');
            var prayerChecks   = [].slice.call(document.querySelectorAll('.notif-prayer-check'));
            var saveBtn        = document.getElementById('notif-save-btn');
            var saveMsg        = document.getElementById('notif-save-msg');
            var statusBadge    = document.getElementById('notif-status-badge');
            var blockedBanner  = document.getElementById('notif-blocked-banner');
            var unconfigBanner = document.getElementById('notif-unconfigured-banner');
            var insecureBanner = document.getElementById('notif-insecure-banner');
            var settingsDiv    = document.getElementById('notif-settings');
            var unsupportedDiv = document.getElementById('notif-unsupported');
            var scriptMissingDiv = document.getElementById('notif-script-missing');
            var notifDetail    = document.getElementById('notif-detail');
            var testWrap       = document.getElementById('notif-test-wrap');
            var testBtn        = document.getElementById('notif-test-btn');

            var state = null;
            var busy  = false;

            window.addEventListener('load', function () {
                // Three different reasons the panel cannot be drawn, and each
                // one sends the reader somewhere different. Telling all three
                // "your browser is too old" is how a missing file gets read as
                // a browser problem and goes unreported for weeks.
                if (!window.MosquePush) {
                    settingsDiv.hidden = true;
                    scriptMissingDiv.hidden = false;
                    setStatus('Unavailable', 'slate');
                    return;
                }

                // Chrome removes serviceWorker entirely on a plain http:// page,
                // so this has to be asked BEFORE support — otherwise an insecure
                // context is reported as an unsupported browser.
                if (!window.MosquePush.secureContext()) {
                    settingsDiv.hidden = true;
                    insecureBanner.hidden = false;
                    setStatus('Unavailable', 'slate');
                    return;
                }

                if (!window.MosquePush.supported()) {
                    settingsDiv.hidden = true;
                    unsupportedDiv.hidden = false;
                    setStatus('Unsupported', 'slate');

                    // An iPhone outside the Home Screen app: not unsupported, just one step away.
                    var install = window.MosquePush.help && window.MosquePush.help({});
                    if (install && install.kind === 'install') {
                        document.getElementById('notif-unsupported-text').textContent = install.title + ': add this site to your Home Screen first.';
                        fillSteps(document.getElementById('notif-install-steps'), install.steps);
                        setStatus('Add to Home Screen', 'slate');
                    }
                    return;
                }

                watch();
                window.MosquePush.status().then(render).catch(function () {
                    setStatus('Unavailable', 'slate');
                });
            });

            function fillSteps(list, steps) {
                list.innerHTML = '';
                steps.forEach(function (step) {
                    var li = document.createElement('li');
                    li.textContent = step;
                    list.appendChild(li);
                });
                list.hidden = false;
            }

            function showBlocked() {
                var help = window.MosquePush.help && window.MosquePush.help({ permission: 'denied' });
                if (help) { fillSteps(document.getElementById('notif-blocked-steps'), help.steps); }
                blockedBanner.hidden = false;
            }

            // Allowed or reset in the browser's settings while away: redraw,
            // and finish turning reminders on if that is what was asked.
            function watch() {
                if (!window.MosquePush.watchPermission) return;
                window.MosquePush.watchPermission(function (permission) {
                    if (permission === 'granted' && state && !state.subscribed) {
                        window.MosquePush.enable(collect(true)).then(function () {
                            return window.MosquePush.status().then(render);
                        });
                        return;
                    }
                    window.MosquePush.status().then(render);
                });
            }

            function render(current) {
                state = current;

                if (!state.secure) {
                    insecureBanner.hidden = false;
                    settingsDiv.hidden = true;
                    setStatus('Unavailable', 'slate');
                    return;
                }

                if (!state.configured) {
                    unconfigBanner.hidden = false;
                    settingsDiv.hidden = true;
                    setStatus('Not set up', 'slate');
                    return;
                }

                settingsDiv.hidden = false;
                blockedBanner.hidden = true;
                if (state.permission === 'denied') { showBlocked(); }

                // "On" means a live subscription, not a remembered intention:
                // a permission revoked in browser settings must not leave this
                // screen claiming reminders are arriving.
                var on = state.subscribed && state.permission === 'granted';

                setToggle(on);
                setStatus(state.permission === 'denied' ? 'Blocked' : (on ? 'Active' : 'Off'),
                          state.permission === 'denied' ? 'rose' : (on ? 'emerald' : 'slate'));

                advanceSelect.value = String(state.prefs.advance_minutes);
                prayerChecks.forEach(function (c) {
                    c.checked = state.prefs.prayers[c.dataset.prayer] !== false;
                });

                notifDetail.style.display = on ? '' : 'none';
                testWrap.hidden = !on;
                saveBtn.disabled = true;
            }

            enabledCheck.addEventListener('change', function () {
                if (busy) return;

                var wantOn = enabledCheck.checked;
                busy = true;
                setStatus(wantOn ? 'Turning on…' : 'Turning off…', 'slate');

                var action = wantOn
                    ? window.MosquePush.enable(collect(true))
                    : window.MosquePush.disable();

                action.then(function (result) {
                    busy = false;

                    if (wantOn && !result.ok) {
                        setToggle(false);
                        notifDetail.style.display = 'none';
                        testWrap.hidden = true;

                        if (result.reason === 'denied') {
                            showBlocked();
                            setStatus('Blocked', 'rose');
                        } else if (result.reason === 'not_configured') {
                            unconfigBanner.hidden = false;
                            setStatus('Not set up', 'slate');
                        } else {
                            setStatus('Off', 'slate');
                        }

                        return;
                    }

                    return window.MosquePush.status().then(render);
                });
            });

            [advanceSelect].concat(prayerChecks).forEach(function (el) {
                el.addEventListener('change', function () { saveBtn.disabled = false; });
            });

            saveBtn.addEventListener('click', function () {
                saveBtn.disabled = true;

                var prefs = collect(enabledCheck.checked);

                Promise.all([
                    window.MosquePush.savePrefs(prefs),
                    // Mirrored onto the account so the choice follows somebody
                    // to their next browser; the subscription row is what the
                    // dispatcher actually reads.
                    fetch('{{ route('profile.notifications') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                        body: JSON.stringify(prefs),
                    }).catch(function () {}),
                ]).then(function (results) {
                    var saved = results[0];

                    if (saved && saved.ok === false && saved.reason === 'not_configured') {
                        unconfigBanner.hidden = false;
                        return;
                    }

                    saveMsg.style.opacity = '1';
                    setTimeout(function () { saveMsg.style.opacity = '0'; }, 2500);

                    return window.MosquePush.status().then(render);
                });
            });

            // A real push through the push service, so this proves the whole
            // path rather than proving only that the tab is open.
            testBtn?.addEventListener('click', function () {
                var original = testBtn.textContent;
                testBtn.textContent = 'Sending…';
                testBtn.disabled = true;

                window.MosquePush.test().then(function (result) {
                    testBtn.disabled = false;
                    testBtn.textContent = result && result.ok
                        ? 'Sent — check your notifications'
                        : 'Could not send a test notification';

                    setTimeout(function () { testBtn.textContent = original; }, 4000);
                });
            });

            function collect(enabled) {
                var prayers = {};
                prayerChecks.forEach(function (c) { prayers[c.dataset.prayer] = c.checked; });

                return {
                    enabled: enabled,
                    advance_minutes: parseInt(advanceSelect.value, 10),
                    prayers: prayers,
                };
            }

            function setToggle(on) {
                enabledCheck.checked = on;
                toggleTrack.classList.toggle('bg-emerald-500', on);
                toggleTrack.classList.toggle('bg-slate-200', !on);
                toggleThumb.classList.toggle('translate-x-6', on);
                toggleThumb.classList.toggle('translate-x-1', !on);
            }

            function setStatus(label, color) {
                var colorMap = {
                    emerald: 'bg-emerald-100 text-emerald-700',
                    slate: 'bg-slate-100 text-slate-500',
                    rose: 'bg-rose-100 text-rose-600',
                };

                statusBadge.textContent = label;
                statusBadge.className =
                    'inline-block rounded-full px-3 py-1 text-xs font-semibold ' + (colorMap[color] || colorMap.slate);
            }
        })();
    </script>
@endsection
