# Prayer Time Notifications

Readers can ask to be reminded before each prayer — 15 minutes, 30 minutes,
whatever they choose. Reminders are delivered as **Web Push** notifications,
which arrive on a phone or laptop whether or not the site is open.

---

## How it works

```
prayer_timings (the masjid's timetable)
        │
        ▼
push:prayer-reminders  ── runs every minute from the scheduler
        │                  finds the reminders due in this minute,
        │                  claims each one in push_deliveries,
        ▼
App\Push\WebPushSender ── signs a VAPID JWT, encrypts the payload,
        │                  posts it to the browser's push service
        ▼
public/sw.js           ── the service worker shows the notification
```

The timing is **on the server**. That is the whole design: the browser cannot
know when the next prayer is, the masjid's timetable can, and a phone with the
tab closed has to be reachable.

> An earlier version scheduled reminders with `setTimeout` inside the service
> worker. That could never work — a service worker is terminated after a few
> seconds of idle and its timers die with it, so the reminder that mattered
> was always the one that never fired. Do not put timers back in `sw.js`.

---

## Setup

### 1. Generate a VAPID key pair

Push services authenticate this server with a VAPID key pair. Without one,
nothing can be delivered.

```bash
php artisan push:vapid-keys --write   # writes VAPID_* into .env
php artisan config:clear
```

Or print the pair and copy it yourself:

```bash
php artisan push:vapid-keys
```

```dotenv
VAPID_SUBJECT="mailto:admin@your-mosque.org"
VAPID_PUBLIC_KEY=BLmfnAnR9...
VAPID_PRIVATE_KEY=LaPjBj45c...
```

**Keep the pair.** Rotating it silently unsubscribes every browser already
subscribed under the old key — everyone has to turn reminders on again. The
`--write` flag refuses to replace an existing pair for that reason.

### 2. Run the scheduler

Reminders are sent by a scheduled command, so the Laravel scheduler must be
running. One cron entry:

```cron
* * * * * cd /path/to/mosque-platform && php artisan schedule:run >> /dev/null 2>&1
```

Under Docker the `scheduler` program in `docker/supervisord.conf` runs
`schedule:work`, which does the same job — nothing extra to set up.

Check it is wired up:

```bash
php artisan schedule:list        # push:prayer-reminders, every minute
php artisan push:prayer-reminders  # run one pass by hand
```

### 3. Serve over HTTPS

Web Push, like the clipboard API, needs a **secure context**. On
`http://192.168.x.x` the browser APIs do not exist at all, and the settings
panel says so rather than drawing a switch that cannot work. `localhost` counts
as secure; a bare LAN IP does not.

---

## What a reader controls

On **Profile → Prayer Time Notifications**, or from the toast offered on the
way in:

| Setting | Values |
|---|---|
| How long before | at prayer time, 5, 10, 15, 20, 30, 45, 60 minutes |
| Which prayers | Fajr, Sunrise, Dhuhr/Jumuah, Asr, Maghrib, Isha |

The choices come from `config/push.php` (`advance_choices`), which the browser
form, the toast, the server-side validation and the dispatcher all read — add a
choice there and it appears everywhere at once.

**Send a test notification** on the profile panel pushes a real message through
the push service, so it proves the whole path — keys, provider, service worker
— rather than proving only that the tab is open.

---

## Rules worth knowing

**A reminder is claimed before it is sent.** Every send inserts a row in
`push_deliveries` keyed `{date}:{prayer}:{advance}`, under a unique index. Two
overlapping dispatcher runs cannot both claim it, so nobody is buzzed twice.
Claims older than a week are pruned nightly.

**A reminder is never resurrected.** `push.window_minutes` (default 2) is how
late a reminder may still go out. A cron that did not run for an hour sends
nothing, because a reminder an hour after the prayer is a message about the
past.

**A Friday Dhuhr reminder uses the Jumuah time** when the masjid has set one —
reminding people about the Dhuhr they are not praying together is the wrong
hour.

**An endpoint the push service rejects as gone is deleted**, not retried. Five
consecutive soft failures also drops it: an endpoint that is gone stays gone,
and retrying it once a minute is a request per minute spent on nobody.

**Notifications speak the reader's language when it is known** — a signed-in
reader's `preferred_language` — and fall back to the site default otherwise. A
push is composed by a cron pass with no request to read a locale from.

**One browser is one row.** `push_subscriptions.endpoint` is unique, so a
shared device where two people sign in in turn hands the subscription over
rather than leaving the first person's reminders on somebody else's screen.

---

## Troubleshooting

| Symptom | Cause |
|---|---|
| Panel says "not set up on this server yet" | No VAPID key pair — run `push:vapid-keys --write`, then `config:clear` |
| Panel says "needs a secure connection" | Site is on plain `http://` over a LAN IP — serve over HTTPS |
| Toggle turns itself back off, badge says "Blocked" | The browser permission was denied; it must be re-allowed in browser settings |
| Nothing arrives, no errors | The scheduler is not running — check `php artisan schedule:list` and the cron entry |
| Test works, real reminders do not | Check the prayer timetable actually has rows for today: `prayer_timings` |

Delivery failures are logged at `warning`/`info` level — `php artisan pail` or
`storage/logs/laravel.log`.

---

## Files

| Path | What it is |
|---|---|
| `config/push.php` | VAPID keys, advance choices, windows, limits |
| `app/Push/WebPushSender.php` | The only place that speaks the Web Push protocol |
| `app/Push/PrayerReminders.php` | Decides which reminders are due, claims and sends them |
| `app/Console/Commands/SendPrayerRemindersCommand.php` | `push:prayer-reminders` |
| `app/Console/Commands/GenerateVapidKeysCommand.php` | `push:vapid-keys` |
| `app/Http/Controllers/NotificationController.php` | Subscribe / unsubscribe / settings / test |
| `public/js/push.js` | `window.MosquePush` — the browser side |
| `public/sw.js` | Service worker: receives a push, shows it |
