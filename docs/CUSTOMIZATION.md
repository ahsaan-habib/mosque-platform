# Customization Guide

Mosque Portal is designed to be adapted for any mosque in the world. This guide covers the most common customization tasks.

---

## Quick Setup Checklist

After installation, go through these steps in the admin panel:

- [ ] **Admin → Users** — change the admin password
- [ ] **Admin → Settings** — set mosque name, address, phone, email
- [ ] **Admin → Settings** — upload mosque logo
- [ ] **Admin → Settings** — set map link and embed URL
- [ ] **Admin → Settings** — configure donation details
- [ ] **Admin → Settings** — add social media links
- [ ] **Admin → Pages** — update homepage content and hero image
- [ ] **Admin → Prayer Timings** — import or generate prayer times
- [ ] **Admin → Prayer Posters** — create a monthly poster template

---

## Branding

### Logo

Upload your mosque's logo through **Admin → Settings → Logo upload**.

- Supported formats: JPEG, PNG, WebP, SVG
- Recommended: square or circular logo, at least 200×200 px
- If no logo is uploaded, the default green dome icon is used

### Colors

The site's green color scheme uses CSS custom properties defined in `resources/css/app.css`. To change the primary color:

```css
:root {
    --color-primary: #0d7a4e;      /* main green */
    --color-primary-light: #e6f5ee; /* light tint */
}
```

Rerun `npm run build` after CSS changes.

### Fonts

The default fonts are **Outfit** (Latin) and **Amiri** (Arabic). To change them, edit `resources/views/layouts/app.blade.php`:

```html
<link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700|amiri:400,700" rel="stylesheet" />
```

Replace with any Google Fonts or Bunny Fonts URL.

---

## Mosque Name and Identity

Set in `.env`:

```env
MOSQUE_NAME="Al-Huda Islamic Center"
MOSQUE_NAME_NATIVE="مركز الهدى الإسلامي"   # Optional Arabic/Urdu/etc. name
MOSQUE_LOCATION="Birmingham, UK"
```

The `MOSQUE_NAME_NATIVE` value is stored and can be appended to the site name as needed.

After updating `.env`:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## Homepage Content

The homepage text, hero image, highlights, and call-to-action buttons are editable through **Admin → Pages → Home**.

The hero image can be:
- A URL to any publicly accessible image
- An uploaded image (via the gallery) referenced by URL

---

## Navigation

The navigation menu is automatically generated from the site's enabled sections. To hide a section:
- Disable all items in that section (e.g., mark all events as inactive)
- Or comment out the route in `routes/web.php` and the nav link in `resources/views/layouts/app.blade.php`

---

## Social Links

Add your mosque's social media accounts through **Admin → Settings → Social links**.

Format: one per line, `Label|URL`

```
Facebook|https://facebook.com/yourmosque
YouTube|https://youtube.com/@yourmosque
WhatsApp|https://wa.me/447911000000
Instagram|https://instagram.com/yourmosque
Telegram|https://t.me/yourmosque
Twitter/X|https://x.com/yourmosque
```

---

## Donation Section

The donation page and homepage donation section are fully customizable through **Admin → Settings → Donation**.

Fields available:
- Homepage section title and text
- Full donation page title and text
- Bank account number (IBAN or local format)
- PayPal / online donation URL
- Reference/message instructions for bank transfers
- Arabic hadith and its tafsir/explanation
- Hadith source (e.g., "Sahih Muslim")

---

## Pages

Static pages (e.g., "About Us", "Contact") can be created through **Admin → Pages**.

Each page has:
- A URL slug (e.g., `about-us` → `/pages/about-us`)
- Rich-text body content
- Optional hero image

---

## Gallery

Upload mosque photos through **Admin → Gallery**. Photos can be:
- Uploaded directly (stored in `storage/app/public`)
- Referenced by external URL

Drag photos to reorder them.

---

## Multi-Language Admin Content

For bilingual content (notices, announcements, events), each content item has separate English and Finnish fields. The public site displays the appropriate version based on the visitor's selected language.

To support a third language in admin-managed content, you would need to add new database columns (migration) and corresponding form fields.

---

## Custom CSS and JavaScript

Add custom styles in `resources/css/app.css` and custom scripts in `resources/js/app.js`.

After changes:
```bash
npm run build
```

Or in development:
```bash
npm run dev
```

---

## Removing the Donate Section

If your mosque does not accept online donations, you can disable the donate section:

1. Remove the donate link from `resources/views/layouts/app.blade.php` (nav and mobile nav)
2. Comment out the donate route in `routes/web.php`
3. Remove the donation section from the homepage view

---

## Environment-Specific Settings

| Setting | Recommended value |
|---------|------------------|
| `APP_ENV` | `production` in production |
| `APP_DEBUG` | `false` in production |
| `QUEUE_CONNECTION` | `database` (simple) or `redis` (recommended) |
| `CACHE_STORE` | `database` or `redis` |
| `SESSION_DRIVER` | `database` or `redis` |
| `FILESYSTEM_DISK` | `public` for local storage, `s3` for AWS |
