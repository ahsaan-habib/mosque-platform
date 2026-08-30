{{--
    Notification prompt — a toast inviting the reader to turn on prayer reminders.

    The offer is made on the way in rather than hidden in settings, because
    nobody goes looking for a feature they have never heard of. It carries the
    advance choice with it: a reader who wants half an hour's warning should not
    have to enable reminders first and find the setting afterwards.

    Our own markup raises no browser prompt by existing — that happens inside
    the Enable button, from a real click.
--}}
@php($pushAdvanceChoices = (array) config('push.advance_choices'))
@php($pushDefaultAdvance = (int) config('push.default_advance_minutes'))

@if (!request()->is('admin*'))
<div id="notif-prompt"
    hidden
    role="dialog"
    aria-labelledby="notif-prompt-title"
    class="fixed bottom-6 right-6 z-50 w-80 max-w-[calc(100vw-2.5rem)] rounded-2xl border border-emerald-200 bg-white p-5 shadow-[0_20px_60px_rgba(0,0,0,0.12)] transition-all duration-300">

    <div class="flex items-start gap-3">
        <div class="flex-shrink-0 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-xl">🔔</div>
        <div class="flex-1 min-w-0">
            <p id="notif-prompt-title" class="text-sm font-semibold text-slate-800">Prayer time notifications</p>
            <p class="mt-0.5 text-xs text-slate-500 leading-snug">Get reminded before each prayer — never miss Salah.</p>
        </div>
        <button type="button" id="notif-prompt-close"
            aria-label="Dismiss"
            class="ml-1 flex-shrink-0 text-slate-400 hover:text-slate-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
            </svg>
        </button>
    </div>

    <div class="mt-4">
        <label for="notif-prompt-advance" class="block text-xs font-medium text-slate-600">Remind me</label>
        <select id="notif-prompt-advance"
            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-emerald-400 focus:outline-none">
            @foreach ($pushAdvanceChoices as $minutes)
                <option value="{{ $minutes }}" @selected($minutes === $pushDefaultAdvance)>
                    {{ $minutes === 0 ? 'At prayer time' : $minutes . ' minutes before' }}
                </option>
            @endforeach
        </select>
    </div>

    <p id="notif-prompt-error" hidden class="mt-3 rounded-xl bg-amber-50 px-3 py-2 text-xs leading-snug text-amber-800"></p>

    <div class="mt-4 flex gap-2">
        <button type="button" id="notif-prompt-enable"
            class="flex-1 rounded-full bg-emerald-700 px-4 py-2 text-xs font-medium text-white transition hover:bg-emerald-800 disabled:opacity-60">
            Enable
        </button>
        <button type="button" id="notif-prompt-later"
            class="flex-1 rounded-full border border-slate-200 px-4 py-2 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
            Not now
        </button>
    </div>
</div>

<script>
(function () {
    // "Not now" is a 30-day snooze in this browser, because the permission
    // belongs to a browser and asking again on a phone is a fair question.
    // The × is "don't ask again" and has no expiry.
    var SNOOZE_KEY   = 'mosque-notif-prompt-snoozed-until';
    var DISMISS_KEY  = 'mosque-notif-prompt-dismissed';
    var SNOOZE_DAYS  = 30;

    var prompt    = document.getElementById('notif-prompt');
    var closeBtn  = document.getElementById('notif-prompt-close');
    var enableBtn = document.getElementById('notif-prompt-enable');
    var laterBtn  = document.getElementById('notif-prompt-later');
    var advance   = document.getElementById('notif-prompt-advance');
    var errorBox  = document.getElementById('notif-prompt-error');

    if (!prompt) return;

    function stored(key) {
        try { return localStorage.getItem(key); } catch (e) { return null; }
    }

    function store(key, value) {
        try { localStorage.setItem(key, value); } catch (e) {}
    }

    if (stored(DISMISS_KEY)) return;

    var snoozedUntil = parseInt(stored(SNOOZE_KEY) || '0', 10);
    if (snoozedUntil && Date.now() < snoozedUntil) return;

    prompt.style.opacity = '0';
    prompt.style.transform = 'translateY(1rem)';
    prompt.style.transition = 'opacity 0.3s, transform 0.3s';

    window.addEventListener('load', function () {
        if (!window.MosquePush) return;

        window.MosquePush.status().then(function (state) {
            // Nothing to offer: already subscribed, permission already spent,
            // no key pair on the server, or a browser that cannot do this.
            if (state.subscribed) return;
            if (!state.supported || !state.secure) return;
            if (!state.configured) return;
            if (state.permission !== 'default') return;

            setTimeout(show, 6000);
        }).catch(function () {});
    });

    function show() {
        prompt.hidden = false;
        requestAnimationFrame(function () {
            prompt.style.opacity = '1';
            prompt.style.transform = 'translateY(0)';
        });
    }

    function hide() {
        prompt.style.opacity = '0';
        prompt.style.transform = 'translateY(1rem)';
        setTimeout(function () { prompt.hidden = true; }, 300);
    }

    closeBtn.addEventListener('click', function () {
        store(DISMISS_KEY, '1');
        hide();
    });

    laterBtn.addEventListener('click', function () {
        store(SNOOZE_KEY, String(Date.now() + SNOOZE_DAYS * 86400000));
        hide();
    });

    enableBtn.addEventListener('click', function () {
        errorBox.hidden = true;
        enableBtn.disabled = true;
        enableBtn.textContent = 'Enabling…';

        window.MosquePush.enable({
            enabled: true,
            advance_minutes: parseInt(advance.value, 10),
        }).then(function (result) {
            if (result.ok) {
                enableBtn.textContent = 'Enabled ✓';
                setTimeout(hide, 1200);

                var dot = document.getElementById('notif-bell-dot');
                if (dot) dot.classList.remove('hidden');

                return;
            }

            enableBtn.disabled = false;
            enableBtn.textContent = 'Enable';

            if (result.reason === 'denied') {
                // The refusal is permanent and silent; saying so beats a
                // button that keeps offering something it cannot deliver.
                store(DISMISS_KEY, '1');
                errorBox.textContent = 'Notifications are blocked for this site. Allow them in your browser settings to turn reminders on.';
            } else if (result.reason === 'not_configured') {
                store(SNOOZE_KEY, String(Date.now() + SNOOZE_DAYS * 86400000));
                errorBox.textContent = 'Reminders are not set up on this site yet. Please check back soon.';
            } else if (result.reason === 'dismissed') {
                errorBox.textContent = 'Permission was not granted. Press Enable to try again.';
            } else {
                errorBox.textContent = 'Something went wrong turning reminders on. Please try again.';
            }

            errorBox.hidden = false;
        });
    });
})();
</script>
@endif
