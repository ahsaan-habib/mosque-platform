<div align="center">

# 🕌 Mosque Portal

**An open-source, globally-adaptable website platform for mosques, Islamic centres, and Muslim community spaces.**

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Docker Ready](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker&logoColor=white)](#docker-quick-start)

[Live Site](https://joensuunmoskeija.fi) · [Quick Start](#quick-start) · [Docker](#docker-quick-start) · [Documentation](#documentation) · [Contributing](CONTRIBUTING.md)

</div>

> **In production:** this platform runs the website of Joensuun Moskeija, the mosque in Joensuu, Finland, at **[joensuunmoskeija.fi](https://joensuunmoskeija.fi)**.
> That site's own branding, timetable and settings live outside this repository; everything here is generic and ready for any mosque.

---

## What Is This?

Mosque Portal gives any mosque in the world a **complete digital home** in minutes. It is a free, open-source Laravel application that any community can deploy, adapt, and own — without ongoing software costs or vendor lock-in.

The platform was built as a form of practical community benefit (sadaqah jāriya): something useful, maintainable, and shareable that serves real worshippers.

---

## Features

| Public Site | Admin Panel |
|-------------|-------------|
| 🕌 Mosque homepage with hero, highlights, map | 🔐 Secure admin dashboard |
| 🕐 Live prayer times with countdown to next salah | 📅 Prayer timing management |
| 🗓️ Prayer schedule with monthly view | 📥 Excel prayer-time import & export |
| 📢 Notices board | 🖨️ Printable prayer poster builder (SVG/PNG) |
| 📣 Announcements | 📝 Rich-text page editor |
| 📅 Events listing | 🖼️ Gallery management with drag-to-reorder |
| 🖼️ Photo gallery | 💰 Donation page editor |
| 💰 Donation page with account details | ⚙️ Full site settings (logo, map, social links) |
| 🌐 Multi-language support (en, fi, ar + extensible) | 👤 Admin user management |
| 📱 Responsive on all screen sizes | 🗓️ Year-generator for prayer times |

---

## Who Can Use This?

- 🕌 **Local mosques** of any size
- 🏛️ **Islamic centres** and musallas
- 🎓 **Student Muslim societies**
- 👨‍👩‍👧 **Muslim community nonprofits**
- 🌍 **Any country** — coordinates, timezone, and language are all configurable

---

## Quick Start

### Option 1 — Docker (Recommended)

The fastest way to get running. No PHP or Node installation needed.

```bash
git clone https://github.com/your-org/mosque-portal.git
cd mosque-portal
cp .env.example .env
```

Edit `.env` with your mosque details (see [Configure Your Mosque](#configure-your-mosque)), then:

```bash
docker compose up -d
```

Visit **http://localhost:8080** — the site is running.
Admin panel: **http://localhost:8080/admin**

### Option 2 — Local (PHP + Node)

```bash
git clone https://github.com/your-org/mosque-portal.git
cd mosque-portal
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run dev
php artisan serve
```

Visit **http://localhost:8000**.

---

## Configure Your Mosque

Open `.env` and set these values before first run:

```env
# ── Identity ──────────────────────────────────────────────────
MOSQUE_NAME="Al-Noor Islamic Centre"
MOSQUE_NAME_NATIVE="مركز النور الإسلامي"   # optional
MOSQUE_LOCATION="London, UK"

# ── Coordinates (for prayer time calculation) ─────────────────
MOSQUE_LATITUDE=51.5074
MOSQUE_LONGITUDE=-0.1278
APP_TIMEZONE=Europe/London

# ── Prayer Calculation ─────────────────────────────────────────
MOSQUE_FAJR_ANGLE=18        # MWL default
MOSQUE_ISHA_ANGLE=17
MOSQUE_ASR_METHOD=standard  # 'standard' or 'hanafi'

# ── Languages ──────────────────────────────────────────────────
# First locale = site default. Built-in: en, fi, ar
MOSQUE_LOCALES=en,ar

# ── First admin account ────────────────────────────────────────
MOSQUE_ADMIN_EMAIL=admin@yourmosque.org
MOSQUE_ADMIN_PASSWORD=ChangeThisNow!

# ── Database ───────────────────────────────────────────────────
DB_CONNECTION=sqlite          # use mysql for production
```

Full reference: see `.env.example` and [config/mosque.php](config/mosque.php).

---

## Timezone Reference

Set `APP_TIMEZONE` to a valid [IANA timezone identifier](https://en.wikipedia.org/wiki/List_of_tz_database_time_zones):

| Country / Region | Timezone |
|-----------------|----------|
| UK | `Europe/London` |
| Germany / France | `Europe/Berlin` / `Europe/Paris` |
| Finland | `Europe/Helsinki` |
| Turkey | `Europe/Istanbul` |
| Saudi Arabia | `Asia/Riyadh` |
| UAE | `Asia/Dubai` |
| Pakistan | `Asia/Karachi` |
| Bangladesh | `Asia/Dhaka` |
| India | `Asia/Kolkata` |
| Malaysia / Singapore | `Asia/Kuala_Lumpur` |
| Indonesia (WIB) | `Asia/Jakarta` |
| Egypt | `Africa/Cairo` |
| Nigeria | `Africa/Lagos` |
| USA (Eastern) | `America/New_York` |
| USA (Central) | `America/Chicago` |
| Canada (Eastern) | `America/Toronto` |
| Australia (AEST) | `Australia/Sydney` |

---

## Prayer Calculation Methods

| Method | Fajr | Isha | Common region |
|--------|------|------|---------------|
| **Muslim World League (MWL)** | 18° | 17° | Global — good default |
| ISNA | 15° | 15° | North America |
| Egyptian Authority | 19.5° | 17.5° | Egypt, Sudan |
| Umm al-Qura | 18.5° | 90 min | Saudi Arabia |
| Karachi / Hanafi | 18° | 18° | South Asia |
| Tehran | 17.7° | 14° | Iran |
| Singapore | 20° | 18° | SEA |

```env
MOSQUE_FAJR_ANGLE=18
MOSQUE_ISHA_ANGLE=17
```

Fine-tune with minute offsets if your local authority differs from the algorithm:

```env
MOSQUE_OFFSET_FAJR=3
MOSQUE_OFFSET_MAGHRIB=-1
```

---

## Languages

| Locale | Language | Status |
|--------|----------|--------|
| `en` | English | ✅ Built-in |
| `fi` | Finnish | ✅ Built-in |
| `ar` | Arabic | ✅ Built-in |
| `ur` | Urdu | Add `lang/ur/ui.php` |
| `fr` | French | Add `lang/fr/ui.php` |
| `tr` | Turkish | Add `lang/tr/ui.php` |
| `bn` | Bengali | Add `lang/bn/ui.php` |
| `ms` | Malay | Add `lang/ms/ui.php` |
| *any* | *any language* | Translate `lang/en/ui.php` |

Enable languages in `.env`:

```env
MOSQUE_LOCALES=en,ar        # English + Arabic
MOSQUE_LOCALES=en,fr,ar     # English + French + Arabic
```

See [docs/LOCALIZATION.md](docs/LOCALIZATION.md) for a full guide, including RTL support.

---

## Default Admin Login

After running `php artisan db:seed`:

| Field | Default value |
|-------|--------------|
| Email | `MOSQUE_ADMIN_EMAIL` from `.env` |
| Password | `MOSQUE_ADMIN_PASSWORD` from `.env` |

**Change the password immediately** through Admin → Users.

---

## Docker Quick Start

```bash
# Clone and configure
git clone https://github.com/your-org/mosque-portal.git && cd mosque-portal
cp .env.example .env   # edit with your mosque settings

# Start (development)
docker compose up -d

# Start (production)
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d

# View logs
docker compose logs -f app

# Run artisan commands
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

Docker handles migrations and initial seeding automatically on first start. See [docs/DOCKER.md](docs/DOCKER.md) for the full guide including HTTPS and reverse proxy setup.

---

## Prayer Times Workflow

1. **Auto-generate** from coordinates: Admin → Prayer Timings → Generate Year
2. **Import from Excel**: Admin → Prayer Timings → Import (download the template first)
3. **Manual entry**: Edit any individual date
4. **Seeder import**: Place `database/seeders/prayer_times.xlsx` and run `php artisan db:seed --class=PrayerTimingSeeder`

See [docs/PRAYER_TIMES.md](docs/PRAYER_TIMES.md) for the full reference.

---

## Prayer Time Notifications

Readers can be reminded 15 or 30 minutes (or 0/5/10/20/45/60) before each
prayer, on a phone or laptop, whether or not the site is open. Delivery is
**Web Push**, timed on the server — so it needs two things set up:

```bash
php artisan push:vapid-keys --write   # generate the VAPID key pair
php artisan config:clear
```

```cron
* * * * * cd /path/to/mosque-platform && php artisan schedule:run >> /dev/null 2>&1
```

Push also needs **HTTPS** — the browser APIs do not exist on a plain `http://`
LAN address. Where any of this is missing the settings panel says so plainly
instead of drawing a switch that cannot work.

See [docs/NOTIFICATIONS.md](docs/NOTIFICATIONS.md) for the full guide.

---

## Routes

### Public

| Path | Page |
|------|------|
| `/` | Homepage |
| `/live-prayer-times` | Live prayer times with countdown |
| `/notices` | Community notices |
| `/announcements` | Mosque announcements |
| `/events` | Upcoming events |
| `/gallery` | Photo gallery |
| `/donate` | Donation information |
| `/pages/{slug}` | Static pages |

### Admin

| Path | Section |
|------|---------|
| `/admin` | Dashboard |
| `/admin/login` | Login |
| `/admin/settings` | Site settings |
| `/admin/pages` | Page editor |
| `/admin/notices` | Notices |
| `/admin/announcements` | Announcements |
| `/admin/events` | Events |
| `/admin/gallery-photos` | Gallery |
| `/admin/prayer-timings` | Prayer times |
| `/admin/prayer-posters` | Prayer poster templates |
| `/admin/users` | Admin users |

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Tailwind CSS, Vite |
| Rich text editor | Tiptap |
| Excel import/export | PhpSpreadsheet |
| Database | SQLite (dev), MySQL 8 / MariaDB 10.6+ (production) |
| Cache / Sessions | Database or Redis |
| Container | Docker + Nginx + PHP-FPM + Supervisor |

---

## Project Structure

```
app/
  Http/Controllers/Admin/    Admin panel controllers
  Http/Controllers/          Public-facing controllers
  Http/Middleware/           SetLocale and admin middleware
  Models/                    Eloquent models
  Support/                   PrayerTimeGenerator, PrayerPosterBuilder, HijriCalendar
config/
  mosque.php                 Mosque-specific configuration (coordinates, locales, etc.)
database/
  migrations/                Database schema
  seeders/
    DatabaseSeeder.php        Initial demo data (reads from config/mosque.php)
    PrayerTimingSeeder.php    Excel prayer-time import seeder
    prayer_times.xlsx         ← Place your mosque's Excel workbook here
docker/
  nginx/default.conf         Nginx site config
  php/php.ini                PHP runtime config
  supervisord.conf           Process manager config
  entrypoint.sh              Container startup script
docs/
  DOCKER.md                  Docker deployment guide
  LOCALIZATION.md            Adding languages
  PRAYER_TIMES.md            Prayer time management
  NOTIFICATIONS.md           Web Push prayer reminders
  CUSTOMIZATION.md           Branding and content customization
lang/
  en/ui.php                  English translations
  fi/ui.php                  Finnish translations
  ar/ui.php                  Arabic translations
resources/
  css/app.css                Tailwind + custom styles
  js/app.js                  Frontend JavaScript
  views/                     Blade templates
routes/web.php               All web routes
```

---

## Adapting for a New Mosque

### Minimum required steps

1. Set `MOSQUE_NAME`, `MOSQUE_LATITUDE`, `MOSQUE_LONGITUDE`, `APP_TIMEZONE` in `.env`
2. Run migrations and seed: `php artisan migrate && php artisan db:seed`
3. Log in to `/admin` and change the admin password
4. Upload the mosque logo in Admin → Settings
5. Import or generate prayer times

### Recommended additional steps

6. Update contact details, address, and map link in Admin → Settings
7. Edit the homepage content in Admin → Pages → Home
8. Configure donation details in Admin → Settings → Donation
9. Add social media links in Admin → Settings → Social
10. Import your mosque's official prayer timetable (Excel)
11. Enable additional languages if needed (`MOSQUE_LOCALES=en,ar`)
12. Create a monthly prayer poster template in Admin → Prayer Posters

---

## Deployment Options

| Option | Best for |
|--------|----------|
| Docker + VPS | Most control, cleanest setup |
| Shared hosting (cPanel/Plesk) | Low-cost hosting accounts |
| Laravel Forge | Managed server provisioning |
| Laravel Vapor | Serverless on AWS |

### Shared hosting

See the [Shared Hosting section](#shared-hosting-upload) below for the Apache/htaccess-based approach.

### Production checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=<generated>
APP_URL=https://yourmosque.org
```

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

## Shared Hosting Upload

For cPanel / Plesk / Hetzner shared hosting:

```bash
composer install --no-dev --optimize-autoloader
npm run build
bash scripts/prepare-shared-hosting.sh
```

Upload:
- `dist/shared-hosting/app` → outside `public_html`
- `dist/shared-hosting/public_html` → into `public_html`

Or, for a whole-project upload (Hetzner style where the full app goes in `public_html`):
- The root `index.php` and `.htaccess` handle the routing transparently
- Make sure Apache `mod_rewrite` is enabled
- `.htaccess` blocks direct access to `.env`, `vendor/`, `storage/`, etc.

---

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md) for the guide.

Priority areas:
- 🌍 Translations into new languages
- 🕐 Prayer time accuracy at extreme latitudes
- 📱 Accessibility improvements
- 🔒 Security hardening
- 📖 Documentation for more deployment scenarios

---

## Security

See [SECURITY.md](SECURITY.md) for responsible disclosure and deployment security guidance.

---

## License

[MIT License](LICENSE) — free to use, modify, and redistribute.

---

## Why This Exists

Many mosques need a simple, professional digital presence but lack the budget or technical capacity for a custom solution. This platform is offered as practical community-benefit software: something working, tested, and shareable that any mosque can own and operate without ongoing cost.

If it helps a mosque stay organized, helps worshippers find prayer times, or reduces the volunteer burden on the administration — that is exactly what it was made for.

> *"Whoever guides someone to goodness will have a reward like one who did it."*
> — Muslim

If you deploy this for a mosque, please verify prayer times carefully before publishing, protect the admin credentials, and review the donation details with care. The community trusts the information on this site.

---

<div align="center">

Made with care for Muslim communities worldwide.

</div>
