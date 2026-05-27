/**
 * Mosque Platform — Service Worker
 * Handles push notification scheduling for prayer times.
 *
 * Version: 1.0.0
 */

const SW_VERSION = '1.0.0';
const CACHE_NAME = `mosque-sw-${SW_VERSION}`;

// ── Install / Activate ────────────────────────────────────────────────────────

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((names) =>
            Promise.all(names.filter((n) => n !== CACHE_NAME).map((n) => caches.delete(n)))
        ).then(() => self.clients.claim())
    );
});

// ── Message from page (schedule prayer notifications) ────────────────────────

self.addEventListener('message', (event) => {
    const { type, prefs, prayers, date } = event.data || {};

    if (type === 'SCHEDULE_PRAYERS') {
        schedulePrayerNotifications(prefs, prayers, date);
    }

    if (type === 'CANCEL_PRAYERS') {
        clearScheduledNotifications();
    }
});

// ── Scheduled timers map (cleared on SW lifecycle events) ────────────────────
const timers = new Map();

function clearScheduledNotifications() {
    timers.forEach((id) => clearTimeout(id));
    timers.clear();
}

/**
 * Schedule browser notifications for each enabled prayer.
 * `prefs` = { enabled, advance_minutes, prayers: {fajr, sunrise, dhuhr, asr, maghrib, isha} }
 * `prayers` = array of { name, time } (time = 'HH:MM:SS')
 * `date` = 'YYYY-MM-DD'
 */
function schedulePrayerNotifications(prefs, prayers, date) {
    if (!prefs || !prefs.enabled) return;

    clearScheduledNotifications();

    const now = Date.now();
    const advanceMs = (prefs.advance_minutes || 0) * 60 * 1000;

    (prayers || []).forEach((prayer) => {
        const prayerKey = prayer.key || prayer.name?.toLowerCase();

        // Check if this prayer is enabled in prefs
        if (prefs.prayers && prefs.prayers[prayerKey] === false) return;

        const timeStr = (prayer.time || '').slice(0, 5); // 'HH:MM'
        if (!timeStr) return;

        const prayerDate = date || new Date().toISOString().slice(0, 10);
        const prayerMs = new Date(`${prayerDate}T${timeStr}:00`).getTime();
        const notifyAt = prayerMs - advanceMs;

        const delay = notifyAt - now;

        if (delay < 0) return; // Already passed

        const timerId = setTimeout(() => {
            const body = prefs.advance_minutes > 0
                ? `${prayer.name} begins in ${prefs.advance_minutes} minute${prefs.advance_minutes !== 1 ? 's' : ''} — ${timeStr}`
                : `${prayer.name} prayer time — ${timeStr}`;

            self.registration.showNotification('🕌 Prayer Time', {
                body,
                icon: '/branding/mosque-logo.png',
                badge: '/branding/mosque-logo.png',
                tag: `prayer-${prayerKey}`,
                renotify: true,
                requireInteraction: false,
                data: { url: self.registration.scope },
            });
        }, delay);

        timers.set(`prayer-${prayerKey}`, timerId);
    });
}

// ── Push event (server-sent, optional) ───────────────────────────────────────

self.addEventListener('push', (event) => {
    let payload = {};

    try {
        payload = event.data?.json() ?? {};
    } catch {
        payload = { title: '🕌 Prayer Time', body: event.data?.text() ?? '' };
    }

    event.waitUntil(
        self.registration.showNotification(payload.title || '🕌 Prayer Time', {
            body:   payload.body || '',
            icon:   payload.icon || '/branding/mosque-logo.png',
            badge:  '/branding/mosque-logo.png',
            tag:    payload.tag || 'prayer',
            data:   { url: payload.url || self.registration.scope },
        })
    );
});

// ── Notification click ────────────────────────────────────────────────────────

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const url = event.notification.data?.url || self.registration.scope;

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
            for (const client of clients) {
                if (client.url === url && 'focus' in client) {
                    return client.focus();
                }
            }
            return self.clients.openWindow(url);
        })
    );
});
