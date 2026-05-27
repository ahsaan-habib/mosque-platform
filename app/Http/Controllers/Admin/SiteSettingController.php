<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::query()->firstOrNew();

        return view('admin.settings.form', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name_fi' => ['required', 'string', 'max:255'],
            'site_name_en' => ['nullable', 'string', 'max:255'],
            'hero_tagline_fi' => ['nullable', 'string', 'max:255'],
            'hero_tagline_en' => ['nullable', 'string', 'max:255'],
            'location_fi' => ['nullable', 'string', 'max:255'],
            'location_en' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'address_fi' => ['nullable', 'string'],
            'address_en' => ['nullable', 'string'],
            'about_text_fi' => ['nullable', 'string'],
            'about_text_en' => ['nullable', 'string'],
            'logo_upload' => ['nullable', 'image', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'donation_image_upload' => ['nullable', 'image', 'max:6144'],
            'remove_donation_image' => ['nullable', 'boolean'],
            'live_prayer_background_upload' => ['nullable', 'image', 'max:6144'],
            'remove_live_prayer_background' => ['nullable', 'boolean'],
            'livestream_url' => ['nullable', 'url'],
            'donation_url' => ['nullable', 'url'],
            'donation_section_title_fi' => ['nullable', 'string', 'max:255'],
            'donation_section_title_en' => ['nullable', 'string', 'max:255'],
            'donation_section_text_fi' => ['nullable', 'string'],
            'donation_section_text_en' => ['nullable', 'string'],
            'donation_page_title_fi' => ['nullable', 'string', 'max:255'],
            'donation_page_title_en' => ['nullable', 'string', 'max:255'],
            'donation_page_text_fi' => ['nullable', 'string'],
            'donation_page_text_en' => ['nullable', 'string'],
            'donation_account_number' => ['nullable', 'string', 'max:255'],
            'donation_reference_notice_fi' => ['nullable', 'string'],
            'donation_reference_notice_en' => ['nullable', 'string'],
            'donation_hadith_arabic' => ['nullable', 'string'],
            'donation_hadith_source_fi' => ['nullable', 'string', 'max:255'],
            'donation_hadith_source_en' => ['nullable', 'string', 'max:255'],
            'donation_tafsir_fi' => ['nullable', 'string'],
            'donation_tafsir_en' => ['nullable', 'string'],
            'map_section_title_fi' => ['nullable', 'string', 'max:255'],
            'map_section_title_en' => ['nullable', 'string', 'max:255'],
            'map_section_text_fi' => ['nullable', 'string'],
            'map_section_text_en' => ['nullable', 'string'],
            'map_link' => ['nullable', 'url'],
            'map_embed_url' => ['nullable', 'url'],
            'social_links' => ['nullable', 'string'],
        ]);

        $settings = SiteSetting::query()->first();
        $logoPath = $settings?->logo_path;
        $donationImagePath = $settings?->donation_image_path;
        $livePrayerBackgroundPath = $settings?->live_prayer_background_path;

        if ($request->boolean('remove_logo') && $logoPath) {
            Storage::disk('public')->delete($logoPath);
            $logoPath = null;
        }

        if ($request->hasFile('logo_upload')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }

            $logoPath = $request->file('logo_upload')->store('branding', 'public');
        }

        if ($request->boolean('remove_donation_image') && $donationImagePath) {
            Storage::disk('public')->delete($donationImagePath);
            $donationImagePath = null;
        }

        if ($request->hasFile('donation_image_upload')) {
            if ($donationImagePath) {
                Storage::disk('public')->delete($donationImagePath);
            }

            $donationImagePath = $request->file('donation_image_upload')->store('branding', 'public');
        }

        if ($request->boolean('remove_live_prayer_background') && $livePrayerBackgroundPath) {
            Storage::disk('public')->delete($livePrayerBackgroundPath);
            $livePrayerBackgroundPath = null;
        }

        if ($request->hasFile('live_prayer_background_upload')) {
            if ($livePrayerBackgroundPath) {
                Storage::disk('public')->delete($livePrayerBackgroundPath);
            }

            $livePrayerBackgroundPath = $request->file('live_prayer_background_upload')->store('branding', 'public');
        }

        $data['social_links'] = collect(preg_split('/\r\n|\r|\n/', $data['social_links'] ?? ''))
            ->filter()
            ->map(function (string $line) {
                [$label, $url] = array_pad(explode('|', $line, 2), 2, null);

                return ['label' => trim((string) $label), 'url' => trim((string) $url)];
            })
            ->filter(fn (array $item) => $item['label'] && $item['url'])
            ->values()
            ->all();

        $data['site_name'] = $data['site_name_fi'];
        $data['hero_tagline'] = $data['hero_tagline_fi'] ?? null;
        $data['location'] = $data['location_fi'] ?? null;
        $data['address'] = $data['address_fi'] ?? null;
        $data['about_text'] = $data['about_text_fi'] ?? null;
        $data['donation_section_title'] = $data['donation_section_title_fi'] ?? null;
        $data['donation_section_text'] = $data['donation_section_text_fi'] ?? null;
        $data['donation_page_title'] = $data['donation_page_title_fi'] ?? null;
        $data['donation_page_text'] = $data['donation_page_text_fi'] ?? null;
        $data['donation_reference_notice'] = $data['donation_reference_notice_fi'] ?? null;
        $data['donation_hadith_source'] = $data['donation_hadith_source_fi'] ?? null;
        $data['donation_tafsir'] = $data['donation_tafsir_fi'] ?? null;
        $data['map_section_title'] = $data['map_section_title_fi'] ?? null;
        $data['map_section_text'] = $data['map_section_text_fi'] ?? null;
        $data['logo_path'] = $logoPath;
        $data['donation_image_path'] = $donationImagePath;
        $data['live_prayer_background_path'] = $livePrayerBackgroundPath;

        SiteSetting::query()->updateOrCreate(['id' => 1], $data);

        return back()->with('status', 'Site settings updated.');
    }
}
