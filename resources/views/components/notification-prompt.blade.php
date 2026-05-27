{{--
    Notification prompt — shows a subtle toast inviting users to enable prayer notifications.
    Hidden by default; appears after 5 seconds if the user hasn't made a choice yet.
--}}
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

    <div class="mt-4 flex gap-2">
        <button type="button" id="notif-prompt-enable"
            class="flex-1 rounded-full bg-emerald-700 px-4 py-2 text-xs font-medium text-white transition hover:bg-emerald-800">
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
    const PROMPT_KEY  = 'mosque-notif-prompt-dismissed';
    const PREFS_KEY   = 'mosque-notif-prefs';
    const prompt      = document.getElementById('notif-prompt');
    const closeBtn    = document.getElementById('notif-prompt-close');
    const enableBtn   = document.getElementById('notif-prompt-enable');
    const laterBtn    = document.getElementById('notif-prompt-later');

    if (!prompt || !('Notification' in window)) return;

    // Don't show if: already enabled, already dismissed, or permission granted/denied
    try {
        const prefs = JSON.parse(localStorage.getItem(PREFS_KEY) || 'null');
        if (prefs && prefs.enabled) return;
        if (localStorage.getItem(PROMPT_KEY)) return;
    } catch (e) {}

    if (Notification.permission !== 'default') return;

    // Show after 6 seconds
    setTimeout(() => {
        prompt.hidden = false;
        requestAnimationFrame(() => { prompt.style.opacity = '1'; prompt.style.transform = 'translateY(0)'; });
    }, 6000);

    const dismiss = (remember = false) => {
        prompt.style.opacity = '0';
        prompt.style.transform = 'translateY(1rem)';
        setTimeout(() => { prompt.hidden = true; }, 300);
        if (remember) {
            try { localStorage.setItem(PROMPT_KEY, '1'); } catch (e) {}
        }
    };

    closeBtn.addEventListener('click', () => dismiss(true));
    laterBtn.addEventListener('click', () => dismiss(false));

    enableBtn.addEventListener('click', async () => {
        const result = await Notification.requestPermission().catch(() => 'default');
        if (result === 'granted') {
            // Save basic prefs
            const defaults = {
                enabled: true,
                advance_minutes: 10,
                prayers: { fajr: true, sunrise: false, dhuhr: true, asr: true, maghrib: true, isha: true }
            };
            try { localStorage.setItem(PREFS_KEY, JSON.stringify(defaults)); } catch (e) {}

            // Show confirmation
            enableBtn.textContent = 'Enabled ✓';
            enableBtn.classList.replace('bg-emerald-700', 'bg-slate-400');

            // Reload so the bell dot updates
            setTimeout(() => window.location.reload(), 1000);
        } else {
            dismiss(true);
        }
    });

    // Initial styles for animation
    prompt.style.opacity = '0';
    prompt.style.transform = 'translateY(1rem)';
    prompt.style.transition = 'opacity 0.3s, transform 0.3s';
})();
</script>
@endif
