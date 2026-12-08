/**
 * Mosque Platform — Web Push client.
 *
 * The one place the browser talks to the push service and to this server.
 * Everything a screen needs is on `window.MosquePush`, so the profile panel,
 * the invitation toast and the header bell describe one state rather than
 * three that drift.
 *
 * Deliberately outside the Vite build, like sw.js: this file is loaded by
 * every page including the admin shell, and a hashed asset that 404s after a
 * rebuild would silently take notifications with it.
 */
(function () {
    'use strict';

    var PREFS_KEY = 'mosque-notif-prefs';
    var ENDPOINT_KEY = 'mosque-notif-endpoint';

    var configPromise = null;

    // ── Storage helpers ──────────────────────────────────────────────────────
    // localStorage throws outright in some privacy modes, so every read and
    // write is guarded and the caller gets a working default either way.

    function readPrefs() {
        var defaults = {
            enabled: false,
            advance_minutes: 15,
            prayers: { fajr: true, sunrise: false, dhuhr: true, asr: true, maghrib: true, isha: true },
        };

        try {
            var saved = JSON.parse(localStorage.getItem(PREFS_KEY) || 'null');
            if (saved && typeof saved === 'object') {
                return {
                    enabled: !!saved.enabled,
                    advance_minutes: typeof saved.advance_minutes === 'number' ? saved.advance_minutes : defaults.advance_minutes,
                    prayers: Object.assign({}, defaults.prayers, saved.prayers || {}),
                };
            }
        } catch (e) {}

        return defaults;
    }

    function writePrefs(prefs) {
        try { localStorage.setItem(PREFS_KEY, JSON.stringify(prefs)); } catch (e) {}
    }

    function rememberEndpoint(endpoint) {
        try {
            if (endpoint) { localStorage.setItem(ENDPOINT_KEY, endpoint); }
            else { localStorage.removeItem(ENDPOINT_KEY); }
        } catch (e) {}
    }

    // ── Environment ──────────────────────────────────────────────────────────

    function supported() {
        return 'serviceWorker' in navigator
            && 'PushManager' in window
            && 'Notification' in window;
    }

    /**
     * Push, like the clipboard, needs a secure context: on http://192.168.x.x
     * none of these APIs exist, so a phone on the local network must be told
     * that rather than shown a switch that cannot work.
     */
    function secureContext() {
        return window.isSecureContext === true;
    }

    function csrf() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '';
    }

    function post(url, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf(),
            },
            body: JSON.stringify(body || {}),
        });
    }

    /** Server-side push settings, fetched once per page. */
    function config() {
        if (!configPromise) {
            configPromise = fetch('/api/notifications/config', {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' },
            })
                .then(function (r) { return r.ok ? r.json() : null; })
                .catch(function () { return null; });
        }

        return configPromise;
    }

    // The applicationServerKey must be raw bytes; the server sends the key
    // base64url-encoded, which is the form VAPID is written in everywhere else.
    function urlBase64ToUint8Array(base64String) {
        var padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        var raw = window.atob(base64);
        var output = new Uint8Array(raw.length);

        for (var i = 0; i < raw.length; ++i) {
            output[i] = raw.charCodeAt(i);
        }

        return output;
    }

    /**
     * The subscription's keys, base64url-encoded. Read through toJSON() rather
     * than getKey() + btoa so this path and the service worker's
     * pushsubscriptionchange path send the same encoding.
     */
    function keysOf(subscription) {
        try {
            var json = subscription.toJSON();
            return (json && json.keys) || {};
        } catch (e) {
            return {};
        }
    }

    function registration() {
        return navigator.serviceWorker.register('/sw.js', { scope: '/' })
            .then(function () { return navigator.serviceWorker.ready; });
    }

    // ── Status ───────────────────────────────────────────────────────────────

    /**
     * One answer to "what can this browser do, and what is it currently doing".
     * Screens branch on this rather than each re-deriving it.
     */
    function status() {
        var prefs = readPrefs();

        if (!supported() || !secureContext()) {
            return Promise.resolve({
                supported: supported(),
                secure: secureContext(),
                configured: false,
                permission: ('Notification' in window) ? Notification.permission : 'default',
                subscribed: false,
                prefs: prefs,
            });
        }

        return Promise.all([config(), registration().then(function (reg) { return reg.pushManager.getSubscription(); })])
            .then(function (results) {
                var cfg = results[0];
                var subscription = results[1];

                if (subscription) {
                    rememberEndpoint(subscription.endpoint);
                } else {
                    rememberEndpoint(null);
                }

                return {
                    supported: true,
                    secure: true,
                    configured: !!(cfg && cfg.configured),
                    config: cfg,
                    permission: Notification.permission,
                    subscribed: !!subscription,
                    endpoint: subscription ? subscription.endpoint : null,
                    prefs: prefs,
                };
            })
            .catch(function () {
                return {
                    supported: true,
                    secure: true,
                    configured: false,
                    permission: Notification.permission,
                    subscribed: false,
                    prefs: prefs,
                };
            });
    }

    // ── Enable ───────────────────────────────────────────────────────────────

    /**
     * Ask for permission, subscribe with the server's VAPID key, and register
     * the endpoint. Resolves with { ok, reason } — never rejects, because
     * every caller is a button that has to say something either way.
     */
    function enable(prefs) {
        prefs = Object.assign(readPrefs(), prefs || {});

        if (!supported()) { return Promise.resolve({ ok: false, reason: 'unsupported' }); }
        if (!secureContext()) { return Promise.resolve({ ok: false, reason: 'insecure_context' }); }

        return config().then(function (cfg) {
            if (!cfg || !cfg.configured || !cfg.public_key) {
                // Spending the one permission prompt to hand the answer to
                // nobody is worse than not asking at all.
                return { ok: false, reason: 'not_configured' };
            }

            return Notification.requestPermission().then(function (permission) {
                if (permission !== 'granted') {
                    return { ok: false, reason: permission === 'denied' ? 'denied' : 'dismissed' };
                }

                return registration().then(function (reg) {
                    return reg.pushManager.getSubscription().then(function (existing) {
                        if (existing) { return existing; }

                        return reg.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array(cfg.public_key),
                        });
                    });
                }).then(function (subscription) {
                    return sendSubscription(subscription, prefs).then(function (ok) {
                        if (!ok) { return { ok: false, reason: 'server_error' }; }

                        prefs.enabled = true;
                        writePrefs(prefs);
                        rememberEndpoint(subscription.endpoint);

                        return { ok: true, endpoint: subscription.endpoint, prefs: prefs };
                    });
                });
            });
        }).catch(function (error) {
            return { ok: false, reason: 'error', error: String(error) };
        });
    }

    function sendSubscription(subscription, prefs) {
        var keys = keysOf(subscription);

        return post('/api/notifications/subscribe', {
            endpoint: subscription.endpoint,
            p256dh_key: keys.p256dh,
            auth_token: keys.auth,
            advance_minutes: prefs.advance_minutes,
            prayer_filters: enabledPrayers(prefs),
        }).then(function (r) { return r.ok; }).catch(function () { return false; });
    }

    function enabledPrayers(prefs) {
        return Object.keys(prefs.prayers || {}).filter(function (key) {
            return prefs.prayers[key];
        });
    }

    // ── Disable ──────────────────────────────────────────────────────────────

    /**
     * Turning reminders off drops the subscription at both ends. The browser
     * permission is left alone: revoking it is the reader's to do, and asking
     * again after they merely paused reminders would spend the one prompt.
     */
    function disable() {
        var prefs = readPrefs();
        prefs.enabled = false;
        writePrefs(prefs);

        if (!supported() || !secureContext()) { return Promise.resolve({ ok: true }); }

        return registration()
            .then(function (reg) { return reg.pushManager.getSubscription(); })
            .then(function (subscription) {
                if (!subscription) { return { ok: true }; }

                var endpoint = subscription.endpoint;

                return subscription.unsubscribe()
                    .catch(function () { return false; })
                    .then(function () {
                        rememberEndpoint(null);
                        return post('/api/notifications/unsubscribe', { endpoint: endpoint })
                            .then(function () { return { ok: true }; })
                            .catch(function () { return { ok: true }; });
                    });
            })
            .catch(function () { return { ok: true }; });
    }

    // ── Save preferences ─────────────────────────────────────────────────────

    /**
     * Change how long beforehand, and which prayers. Subscribing is what makes
     * a preference reach the server, so a save on a browser that granted
     * permission but has no subscription re-subscribes rather than failing.
     */
    function savePrefs(prefs) {
        prefs = Object.assign(readPrefs(), prefs || {});
        writePrefs(prefs);

        if (!prefs.enabled) { return disable().then(function () { return { ok: true, prefs: prefs }; }); }
        if (!supported() || !secureContext()) { return Promise.resolve({ ok: false, reason: 'unsupported', prefs: prefs }); }

        return status().then(function (state) {
            if (!state.configured) { return { ok: false, reason: 'not_configured', prefs: prefs }; }
            if (state.permission !== 'granted' || !state.subscribed) {
                return enable(prefs);
            }

            return post('/api/notifications/filters', {
                endpoint: state.endpoint,
                advance_minutes: prefs.advance_minutes,
                prayer_filters: enabledPrayers(prefs),
            }).then(function (response) {
                // The endpoint the server knows about can be gone — cleared
                // site data, a rotated key pair. Re-subscribe rather than
                // leaving somebody switched on and hearing nothing.
                if (response.status === 404) { return enable(prefs); }

                return { ok: response.ok, prefs: prefs };
            }).catch(function () {
                return { ok: false, reason: 'network', prefs: prefs };
            });
        });
    }

    // ── Test ─────────────────────────────────────────────────────────────────

    /** Ask the server to push one real notification to this browser. */
    function test() {
        return status().then(function (state) {
            if (!state.subscribed || !state.endpoint) {
                return { ok: false, reason: 'not_subscribed' };
            }

            return post('/api/notifications/test', { endpoint: state.endpoint })
                .then(function (response) {
                    return response.json().catch(function () { return { ok: response.ok }; });
                })
                .catch(function () { return { ok: false, reason: 'network' }; });
        });
    }

    // ── Help: blocked, or an iPhone that needs the Home Screen first ──────────

    /**
     * True on an iPhone or iPad. iPadOS reports itself as a Mac, so a Mac
     * with a touch screen counts too.
     */
    function isIOS() {
        var ua = navigator.userAgent || '';
        return /iPad|iPhone|iPod/.test(ua)
            || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1);
    }

    function standalone() {
        return navigator.standalone === true
            || (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches);
    }

    /**
     * What stands between this reader and reminders, with the steps for their
     * own browser — null when the Enable button alone will do. A site cannot
     * unblock itself or raise the prompt again once refused, so the most it
     * can do is say exactly where the switch is.
     *
     * @returns {{kind: string, title: string, steps: string[]}|null}
     */
    function help(state) {
        var site = location.hostname;
        var ua = navigator.userAgent || '';

        // Safari on iPhone/iPad offers push only to a site added to the Home
        // Screen (iOS 16.4+), and opened from there.
        if (isIOS() && !standalone() && !supported()) {
            return {
                kind: 'install',
                title: 'Reminders on iPhone and iPad',
                lede: 'Your phone allows reminders for sites on the Home Screen:',
                steps: [
                    'Open this site in Safari and tap the Share button (the square with an arrow).',
                    'Choose “Add to Home Screen”, then “Add”.',
                    'Open the site from the new icon on your Home Screen and tap Enable.',
                ],
            };
        }

        if (!state || state.permission !== 'denied') { return null; }

        var steps;

        if (isIOS()) {
            steps = [
                'Open the Settings app and tap Notifications.',
                'Find this site’s icon in the list and turn on “Allow Notifications”.',
                'Come back here: reminders turn on by themselves.',
            ];
        } else if (/SamsungBrowser/.test(ua)) {
            steps = [
                'Tap the menu (☰) → Settings → Sites and downloads → Site permissions → Notifications.',
                'Turn notifications on, and if ' + site + ' is listed as blocked, allow it.',
                'Still blocked? Open the phone’s Settings → Apps → Samsung Internet → Notifications and allow them.',
                'Come back here: reminders turn on by themselves.',
            ];
        } else if (/Firefox|FxiOS/.test(ua)) {
            steps = [
                'Tap or click the lock icon at the left of the address bar.',
                'Change Notifications from Blocked to Allow (or clear the block).',
                'Come back here and tap “I’ve allowed it”.',
            ];
        } else if (/Android/.test(ua)) {
            // Chrome lists Permissions under the address-bar icon only when
            // this one site is blocked. With no such row, notifications are
            // off for the whole browser: in its settings, or in Android's
            // settings for the browser app.
            var app = /EdgA/.test(ua) ? 'Edge' : (/OPR/.test(ua) ? 'Opera' : 'Chrome');
            steps = [
                'Tap the icon at the left of the address bar. If it shows Permissions → Notifications, choose Allow.',
                'No Permissions there? Tap ⋮ → Settings → Site settings → Notifications and switch them on. If ' + site + ' is under Blocked, tap it and choose Allow.',
                'Still blocked? Open the phone’s Settings → Apps → ' + app + ' → Notifications and allow them.',
                'Come back here: reminders turn on by themselves.',
            ];
        } else if (/Safari/.test(ua) && !/Chrome|Chromium|Edg/.test(ua)) {
            steps = [
                'Open Safari → Settings → Websites → Notifications.',
                'Set ' + site + ' to Allow.',
                'Come back here and tap “I’ve allowed it”.',
            ];
        } else {
            steps = [
                'Click the icon at the left of the address bar (next to ' + site + ').',
                'Set Notifications to Allow.',
                'Come back here: reminders turn on by themselves.',
            ];
        }

        return {
            kind: 'blocked',
            title: 'Notifications are blocked',
            lede: 'Only you can switch them back on. In this browser:',
            steps: steps,
        };
    }

    /**
     * Call back whenever the notification permission may have changed: the
     * Permissions API reports it live where it exists, and coming back to the
     * tab from the browser's settings catches the rest.
     */
    function watchPermission(callback) {
        var last = ('Notification' in window) ? Notification.permission : 'default';

        function check() {
            var now = ('Notification' in window) ? Notification.permission : 'default';
            if (now !== last) {
                last = now;
                callback(now);
            }
        }

        try {
            navigator.permissions.query({ name: 'notifications' }).then(function (status) {
                status.onchange = check;
            }).catch(function () {});
        } catch (e) {}

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') { check(); }
        });
        window.addEventListener('focus', check);
    }

    window.MosquePush = {
        supported: supported,
        secureContext: secureContext,
        config: config,
        status: status,
        enable: enable,
        disable: disable,
        savePrefs: savePrefs,
        test: test,
        readPrefs: readPrefs,
        writePrefs: writePrefs,
        enabledPrayers: enabledPrayers,
        help: help,
        watchPermission: watchPermission,
    };
})();
