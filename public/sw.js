/**
 * Mosque Platform — Service Worker
 *
 * Receives prayer reminders pushed by the server over the Web Push protocol.
 *
 * There used to be a `setTimeout` here scheduling each prayer hours ahead.
 * That could never work: a service worker is terminated after a few seconds
 * of idle and its timers die with it, so the reminder that mattered — the one
 * for a prayer later in the day, on a phone with the tab closed — was the one
 * that never fired. Timing belongs on the server; this file only shows what
 * arrives.
 *
 * Version: 2.0.0
 */

const SW_VERSION = '2.0.0';

// ── Install / Activate ────────────────────────────────────────────────────────

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        // Caches left by the previous version. Nothing is cached now: pages are
        // already cached server-side, and an offline cache keyed on a version it
        // cannot see would serve somebody yesterday's prayer times.
        caches.keys()
            .then((names) => Promise.all(names.filter((n) => n.startsWith('mosque-sw-')).map((n) => caches.delete(n))))
            .then(() => self.clients.claim())
    );
});

// ── Push ──────────────────────────────────────────────────────────────────────

self.addEventListener('push', (event) => {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch {
        payload = { body: event.data ? event.data.text() : '' };
    }

    const title = payload.title || '🕌 Prayer Time';

    event.waitUntil(
        self.registration.showNotification(title, {
            body:   payload.body || '',
            icon:   payload.icon || '/branding/mosque-logo.png',
            badge:  payload.badge || '/branding/mosque-logo.png',
            tag:    payload.tag || 'prayer',
            // A later reminder replaces an earlier one under the same tag
            // rather than stacking: a lock screen with six prayer cards on it
            // is a mess nobody reads.
            renotify: true,
            requireInteraction: false,
            timestamp: Date.now(),
            data: { url: payload.url || self.registration.scope },
        })
    );
});

// ── Subscription rotation ─────────────────────────────────────────────────────

/**
 * A push service may retire an endpoint on its own. Without this the browser
 * stays "switched on" in the UI and hears nothing for ever, which is the exact
 * failure that is hardest to report.
 */
self.addEventListener('pushsubscriptionchange', (event) => {
    event.waitUntil(
        fetch('/api/notifications/config', { credentials: 'same-origin' })
            .then((r) => (r.ok ? r.json() : null))
            .then((config) => {
                if (!config || !config.configured || !config.public_key) return null;

                return self.registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(config.public_key),
                });
            })
            .then((subscription) => {
                if (!subscription) return null;

                const json = subscription.toJSON();

                return fetch('/api/notifications/subscribe', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        endpoint: subscription.endpoint,
                        p256dh_key: json.keys && json.keys.p256dh,
                        auth_token: json.keys && json.keys.auth,
                    }),
                });
            })
            .catch(() => {})
    );
});

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = self.atob(base64);
    const output = new Uint8Array(raw.length);

    for (let i = 0; i < raw.length; ++i) {
        output[i] = raw.charCodeAt(i);
    }

    return output;
}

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
