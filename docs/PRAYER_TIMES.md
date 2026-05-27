# Prayer Times Guide

Prayer times are the core feature of Mosque Portal. This guide explains all the ways to provide, manage, and display prayer times.

---

## Overview

Prayer times can come from three sources:

| Source | Best for |
|--------|----------|
| **Auto-calculation** | Generating a full year of times from coordinates |
| **Excel import** | Importing an official timetable from your local authority |
| **Manual entry** | Correcting individual dates or entering special times |

All three sources can be used together. Manual overrides are preserved during imports.

---

## 1. Auto-Calculated Prayer Times

### Configure your mosque location

In `.env`:

```env
MOSQUE_LATITUDE=51.5074
MOSQUE_LONGITUDE=-0.1278
APP_TIMEZONE=Europe/London
MOSQUE_FAJR_ANGLE=18
MOSQUE_ISHA_ANGLE=17
MOSQUE_ASR_METHOD=standard
```

### Generate times from the admin panel

1. Go to **Admin → Prayer Timings**
2. Click **Generate Year**
3. Select the year and confirm

The generator uses your latitude, longitude, timezone, and angles to produce times for every day of the year.

### Calculation method

The built-in calculator uses the NOAA solar algorithm, which is accurate for most latitudes. For extreme northern or southern locations (above ~60°N or below ~60°S), some summer/winter days may require manual correction — the calculator applies a fallback proportional formula in those cases.

### Prayer angle reference

| Method | Fajr | Isha | Used by |
|--------|------|------|---------|
| Muslim World League (MWL) | 18° | 17° | Global default |
| ISNA | 15° | 15° | North America |
| Egypt | 19.5° | 17.5° | Egypt, Sudan |
| Umm al-Qura | 18.5° | 90 min after Maghrib | Saudi Arabia |
| Karachi / Hanafi | 18° | 18° | South Asia, Central Asia |
| Tehran | 17.7° | 14° | Iran |
| Singapore | 20° | 18° | Singapore, Malaysia |

### Asr method

- `standard` — Shadow length = object length + shadow at noon (Shafi'i, Maliki, Hanbali)
- `hanafi` — Shadow length = 2× object length + shadow at noon (Hanafi school)

### Fine-tuning with minute offsets

If the calculated times differ slightly from your local authority, apply minute offsets:

```env
MOSQUE_OFFSET_FAJR=5      # add 5 minutes to Fajr
MOSQUE_OFFSET_MAGHRIB=-2  # subtract 2 minutes from Maghrib
```

---

## 2. Excel Import

### Download the template

From the admin panel: **Admin → Prayer Timings → Download Template**

The template has these columns:

| Column | Description |
|--------|-------------|
| `date` | YYYY-MM-DD or Excel date value |
| `day_label` | e.g. "Fri", "Jumu'ah" |
| `hijri_year` | 4-digit Hijri year |
| `hijri_month` | 1–12 |
| `hijri_day` | 1–30 |
| `hijri_month_name` | e.g. "Ramadan" |
| `hijri_label` | e.g. "1st of Ramadan" |
| `fajr` | HH:MM |
| `sunrise` | HH:MM |
| `dhuhr` | HH:MM |
| `asr` | HH:MM |
| `maghrib` | HH:MM |
| `isha` | HH:MM |
| `jumuah` | HH:MM (Friday only) |
| `special_label` | e.g. "Eid ul-Fitr" |
| `notes` | Any additional notes |
| `is_manual_override` | TRUE/FALSE |

### Import from admin panel

1. Fill in the template with your mosque's official times
2. Go to **Admin → Prayer Timings → Import**
3. Upload the Excel file
4. Review the imported data

### Seeder-based import (for initial setup)

Place your Excel file at:

```
database/seeders/prayer_times.xlsx
```

Name each worksheet with its 4-digit year (`2025`, `2026`, etc.). Then run:

```bash
php artisan db:seed --class=PrayerTimingSeeder
```

To import only a specific year:

```bash
PRAYER_SEED_YEAR=2026 php artisan db:seed --class=PrayerTimingSeeder
```

---

## 3. Manual Entry

Each prayer timing row can be edited individually in **Admin → Prayer Timings**. Set `is_manual_override = true` on a row to prevent the generate-year tool from overwriting it.

---

## 4. Jumuah (Friday Prayer)

Set the Jumuah time per row in the `jumuah` column. This time is displayed separately on the prayer times page every Friday.

---

## 5. Hijri Dates

Hijri date fields (`hijri_year`, `hijri_month`, `hijri_day`, `hijri_month_name`, `hijri_label`) are optional but displayed on the prayer times page and prayer posters when present.

The admin panel includes a **Bulk Hijri Update** tool that can fill in Hijri dates for a range of rows using a reference date.

---

## 6. Prayer Poster Templates

The **Prayer Posters** section lets you create printable monthly prayer timetable posters:

1. Go to **Admin → Prayer Posters**
2. Create or edit a template
3. Configure columns, colors, header, footer
4. Preview and download as SVG or PNG

The poster pulls prayer times for the configured date range automatically.

---

## Troubleshooting

| Issue | Likely cause |
|-------|-------------|
| All times show "00:00" | Coordinates are 0,0 — set `MOSQUE_LATITUDE` and `MOSQUE_LONGITUDE` |
| Fajr time is wrong | Adjust `MOSQUE_FAJR_ANGLE` or apply a `MOSQUE_OFFSET_FAJR` |
| Summer Fajr unavailable | High latitude — the sun doesn't go far enough below horizon; use manual override or an official table |
| Import returns no rows | Check that the first row has column headers exactly as in the template |
| Existing rows not updated | By design — the seeder only inserts missing dates to protect manual corrections |
