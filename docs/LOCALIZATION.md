# Localization Guide

Mosque Portal supports multiple languages out of the box and is designed to be extended to any language.

## Built-in Languages

| Locale | Language | File |
|--------|----------|------|
| `en`   | English  | `lang/en/ui.php` |
| `fi`   | Finnish (Suomi) | `lang/fi/ui.php` |
| `ar`   | Arabic (العربية) | `lang/ar/ui.php` |

---

## Enabling Languages

Set `MOSQUE_LOCALES` in your `.env` file. The **first** locale is the site default.

```env
# English only
MOSQUE_LOCALES=en

# English + Arabic
MOSQUE_LOCALES=en,ar

# Finnish + English (original Joensuu setup)
MOSQUE_LOCALES=fi,en

# English + Urdu + Arabic
MOSQUE_LOCALES=en,ur,ar
```

The language switcher in the header and mobile menu will appear automatically when more than one locale is enabled.

---

## Adding a New Language

### 1. Create the language file

```bash
mkdir -p lang/ur
cp lang/en/ui.php lang/ur/ui.php
```

### 2. Translate all strings

Edit `lang/ur/ui.php` and replace every English value with its translation. The **keys** (left side) must not change.

Translate:
```php
'locale_name' => 'اردو',          // how this language names itself
'nav' => [
    'home' => 'ہوم',
    'prayer_times' => 'نماز کے اوقات',
    // ...
],
// ... all other keys
```

### 3. Enable in .env

```env
MOSQUE_LOCALES=en,ur
```

### 4. Test

Visit the site and use the language switcher. Verify all pages render correctly.

---

## Right-to-Left (RTL) Languages

Arabic, Urdu, Hebrew, Farsi, and other RTL languages require `dir="rtl"` on the HTML element. To enable RTL for a specific locale, edit `resources/views/layouts/app.blade.php`:

```blade
@php
    $rtlLocales = ['ar', 'ur', 'fa', 'he'];
    $isRtl = in_array(app()->getLocale(), $rtlLocales);
@endphp

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
```

Also add RTL CSS overrides in `resources/css/app.css`:

```css
[dir="rtl"] .site-brand { flex-direction: row-reverse; }
[dir="rtl"] nav         { direction: rtl; }
/* Add other RTL overrides as needed */
```

---

## Admin Panel Localization

The admin panel currently displays in English only. Admin labels and form fields are hardcoded in English, which is intentional for simplicity. The **public-facing content** is bilingual/multilingual through the locale tab system in the settings form.

To add a third locale tab (e.g., Arabic) in the admin settings form, edit `resources/views/admin/settings/form.blade.php` and duplicate the `fi` / `en` tab pattern for `ar`.

---

## Prayer Name Localization

Prayer names (Fajr, Dhuhr, Asr, etc.) in `lang/{locale}/ui.php` under the `prayer` key can be translated to local equivalents:

```php
// Malay example
'fajr'    => 'Subuh',
'dhuhr'   => 'Zohor',
'asr'     => 'Asar',
'maghrib' => 'Maghrib',
'isha'    => 'Isyak',
```

---

## Date and Time Formatting

The `app.php` locale setting also controls how PHP formats dates. For locales that use non-Gregorian calendars, the Hijri date fields in the prayer timings table provide native Islamic date display.

---

## Community Contributions

If you translate Mosque Portal into a new language and it works well, please consider opening a pull request to share the translation file with other communities.
