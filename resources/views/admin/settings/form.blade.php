@php($title = 'Site Settings')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header"><div><p class="section-kicker">Settings</p><h1 class="section-title">Global site settings</h1></div></div>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="admin-form-grid">
            <div><label class="form-label">Phone</label><input class="form-input" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}"></div>
            <div><label class="form-label">Email</label><input class="form-input" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}"></div>
            <div><label class="form-label">Livestream URL</label><input class="form-input" name="livestream_url" value="{{ old('livestream_url', $settings->livestream_url) }}"></div>
            <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
                <div class="locale-tabs__header">
                    <p class="locale-tabs__title">Public-facing text appears per language. Finnish is required and acts as fallback.</p>
                    <div class="locale-tabs__actions">
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                    </div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="fi">
                    <div><label class="form-label">Site name (Finnish)</label><input class="form-input" name="site_name_fi" value="{{ old('site_name_fi', $settings->site_name_fi ?? $settings->site_name) }}" required></div>
                    <div><label class="form-label">Hero tagline (Finnish)</label><input class="form-input" name="hero_tagline_fi" value="{{ old('hero_tagline_fi', $settings->hero_tagline_fi ?? $settings->hero_tagline) }}" placeholder="Short line shown in the homepage hero"></div>
                    <div><label class="form-label">Location (Finnish)</label><input class="form-input" name="location_fi" value="{{ old('location_fi', $settings->location_fi ?? $settings->location) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Address (Finnish)</label><textarea class="form-input min-h-28" name="address_fi">{{ old('address_fi', $settings->address_fi ?? $settings->address) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">About text (Finnish)</label><textarea class="form-input min-h-32" name="about_text_fi">{{ old('about_text_fi', $settings->about_text_fi ?? $settings->about_text) }}</textarea></div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="en">
                    <div><label class="form-label">Site name (English)</label><input class="form-input" name="site_name_en" value="{{ old('site_name_en', $settings->site_name_en) }}"></div>
                    <div><label class="form-label">Hero tagline (English)</label><input class="form-input" name="hero_tagline_en" value="{{ old('hero_tagline_en', $settings->hero_tagline_en) }}" placeholder="Short line shown in the homepage hero"></div>
                    <div><label class="form-label">Location (English)</label><input class="form-input" name="location_en" value="{{ old('location_en', $settings->location_en) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Address (English)</label><textarea class="form-input min-h-28" name="address_en">{{ old('address_en', $settings->address_en) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">About text (English)</label><textarea class="form-input min-h-32" name="about_text_en">{{ old('about_text_en', $settings->about_text_en) }}</textarea></div>
                </div>
            </div>
        </section>

        <section class="admin-form-grid">
            <div class="md:col-span-2">
                <p class="section-kicker">Branding</p>
                <h2 class="section-title text-2xl">Logo and visuals</h2>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Logo upload</label>
                <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="logo_upload" accept="image/*">
                <p class="mt-2 text-xs text-slate-500">If no custom logo is uploaded, the site uses the built-in mosque logo asset.</p>
                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <img src="{{ $settings->resolved_logo_url }}" alt="Current logo" class="h-20 w-20 rounded-full border border-emerald-900/10 bg-white object-contain p-2">
                    @if ($settings->logo_path)
                        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_logo" value="1"> Remove uploaded logo</label>
                    @endif
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Live prayer background image</label>
                <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="live_prayer_background_upload" accept="image/*">
                <p class="mt-2 text-xs text-slate-500">Used on the live prayer times page. If nothing is uploaded, the current default background image stays in place.</p>
                <div class="mt-4 flex flex-wrap items-center gap-4">
                    <img src="{{ $settings->resolved_live_prayer_background_url }}" alt="Live prayer background" class="h-36 rounded-[1.5rem] border border-emerald-900/10 bg-white object-cover">
                    @if ($settings->live_prayer_background_path)
                        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_live_prayer_background" value="1"> Restore default live prayer background</label>
                    @endif
                </div>
            </div>
        </section>

        <section class="admin-form-grid">
            <div class="md:col-span-2">
                <p class="section-kicker">Donation</p>
                <h2 class="section-title text-2xl">Homepage donation section and donation page</h2>
            </div>
            <div><label class="form-label">Donation URL</label><input class="form-input" name="donation_url" value="{{ old('donation_url', $settings->donation_url) }}"></div>
            <div><label class="form-label">Account number</label><input class="form-input" name="donation_account_number" value="{{ old('donation_account_number', $settings->donation_account_number) }}" placeholder="FI6315443000453030"></div>
            <div class="md:col-span-2"><label class="form-label">Arabic hadith</label><textarea class="form-input min-h-28 font-arabic text-2xl" name="donation_hadith_arabic">{{ old('donation_hadith_arabic', $settings->donation_hadith_arabic) }}</textarea></div>
            <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
                <div class="locale-tabs__header">
                    <p class="locale-tabs__title">Donation copy is bilingual. The Arabic hadith itself stays shared.</p>
                    <div class="locale-tabs__actions">
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                    </div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="fi">
                    <div class="md:col-span-2"><label class="form-label">Homepage donation title (Finnish)</label><input class="form-input" name="donation_section_title_fi" value="{{ old('donation_section_title_fi', $settings->donation_section_title_fi ?? $settings->donation_section_title) }}" placeholder="Support the masjid and those in need"></div>
                    <div class="md:col-span-2"><label class="form-label">Homepage donation text (Finnish)</label><textarea class="form-input min-h-28" name="donation_section_text_fi">{{ old('donation_section_text_fi', $settings->donation_section_text_fi ?? $settings->donation_section_text) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">Donation page title (Finnish)</label><input class="form-input" name="donation_page_title_fi" value="{{ old('donation_page_title_fi', $settings->donation_page_title_fi ?? $settings->donation_page_title) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Donation page main text (Finnish)</label><textarea class="form-input min-h-40" name="donation_page_text_fi">{{ old('donation_page_text_fi', $settings->donation_page_text_fi ?? $settings->donation_page_text) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">Reference / message notice (Finnish)</label><textarea class="form-input min-h-28" name="donation_reference_notice_fi">{{ old('donation_reference_notice_fi', $settings->donation_reference_notice_fi ?? $settings->donation_reference_notice) }}</textarea></div>
                    <div><label class="form-label">Hadith source (Finnish)</label><input class="form-input" name="donation_hadith_source_fi" value="{{ old('donation_hadith_source_fi', $settings->donation_hadith_source_fi ?? $settings->donation_hadith_source) }}" placeholder="Sahih Muslim"></div>
                    <div class="md:col-span-2"><label class="form-label">Explanation / tafsir (Finnish)</label><textarea class="form-input min-h-40" name="donation_tafsir_fi">{{ old('donation_tafsir_fi', $settings->donation_tafsir_fi ?? $settings->donation_tafsir) }}</textarea></div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="en">
                    <div class="md:col-span-2"><label class="form-label">Homepage donation title (English)</label><input class="form-input" name="donation_section_title_en" value="{{ old('donation_section_title_en', $settings->donation_section_title_en) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Homepage donation text (English)</label><textarea class="form-input min-h-28" name="donation_section_text_en">{{ old('donation_section_text_en', $settings->donation_section_text_en) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">Donation page title (English)</label><input class="form-input" name="donation_page_title_en" value="{{ old('donation_page_title_en', $settings->donation_page_title_en) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Donation page main text (English)</label><textarea class="form-input min-h-40" name="donation_page_text_en">{{ old('donation_page_text_en', $settings->donation_page_text_en) }}</textarea></div>
                    <div class="md:col-span-2"><label class="form-label">Reference / message notice (English)</label><textarea class="form-input min-h-28" name="donation_reference_notice_en">{{ old('donation_reference_notice_en', $settings->donation_reference_notice_en) }}</textarea></div>
                    <div><label class="form-label">Hadith source (English)</label><input class="form-input" name="donation_hadith_source_en" value="{{ old('donation_hadith_source_en', $settings->donation_hadith_source_en) }}" placeholder="Sahih Muslim"></div>
                    <div class="md:col-span-2"><label class="form-label">Explanation / tafsir (English)</label><textarea class="form-input min-h-40" name="donation_tafsir_en">{{ old('donation_tafsir_en', $settings->donation_tafsir_en) }}</textarea></div>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Donation image</label>
                <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="donation_image_upload" accept="image/*">
                <div class="mt-4 flex flex-wrap items-center gap-4">
                    @if ($settings->resolved_donation_image_url)
                        <img src="{{ $settings->resolved_donation_image_url }}" alt="Donation image" class="h-36 rounded-[1.5rem] border border-emerald-900/10 bg-white object-cover">
                    @else
                        <p class="text-sm text-slate-500">No donation image uploaded yet.</p>
                    @endif
                    @if ($settings->donation_image_path)
                        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_donation_image" value="1"> Remove uploaded donation image</label>
                    @endif
                </div>
            </div>
        </section>

        <section class="admin-form-grid">
            <div class="md:col-span-2">
                <p class="section-kicker">Map</p>
                <h2 class="section-title text-2xl">Homepage location map section</h2>
            </div>
            <div><label class="form-label">Map link</label><input class="form-input" name="map_link" value="{{ old('map_link', $settings->map_link) }}" placeholder="https://maps.app.goo.gl/..."></div>
            <div><label class="form-label">Embed URL</label><input class="form-input" name="map_embed_url" value="{{ old('map_embed_url', $settings->map_embed_url) }}" placeholder="Optional direct embed URL"></div>
            <div class="md:col-span-2 locale-tabs" data-locale-tabs data-locale-tabs-default="fi">
                <div class="locale-tabs__header">
                    <p class="locale-tabs__title">Map section content is bilingual; links stay shared.</p>
                    <div class="locale-tabs__actions">
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="fi">Finnish (default)</button>
                        <button type="button" class="locale-tabs__button" data-locale-tab-button="en">English</button>
                    </div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="fi">
                    <div class="md:col-span-2"><label class="form-label">Map section title (Finnish)</label><input class="form-input" name="map_section_title_fi" value="{{ old('map_section_title_fi', $settings->map_section_title_fi ?? $settings->map_section_title) }}" placeholder="Visit the mosque"></div>
                    <div class="md:col-span-2"><label class="form-label">Map section text (Finnish)</label><textarea class="form-input min-h-28" name="map_section_text_fi">{{ old('map_section_text_fi', $settings->map_section_text_fi ?? $settings->map_section_text) }}</textarea></div>
                </div>
                <div class="locale-tabs__panel md:grid md:grid-cols-2 md:gap-4" data-locale-tab-panel="en">
                    <div class="md:col-span-2"><label class="form-label">Map section title (English)</label><input class="form-input" name="map_section_title_en" value="{{ old('map_section_title_en', $settings->map_section_title_en) }}"></div>
                    <div class="md:col-span-2"><label class="form-label">Map section text (English)</label><textarea class="form-input min-h-28" name="map_section_text_en">{{ old('map_section_text_en', $settings->map_section_text_en) }}</textarea></div>
                </div>
            </div>
            <div class="md:col-span-2"><p class="text-xs text-slate-500">If embed URL is empty, the homepage map will use the mosque address automatically for the embedded map and the map link for the external directions button.</p></div>
        </section>

        <section class="admin-form-grid">
            <div class="md:col-span-2"><label class="form-label">Social links, one per line, `Label|URL`</label><textarea class="form-input min-h-32" name="social_links">{{ old('social_links', collect($settings->social_links ?? [])->map(fn ($item) => $item['label'].'|'.$item['url'])->implode("\n")) }}</textarea></div>
            <div class="md:col-span-2"><button class="admin-button">Save settings</button></div>
        </section>
    </form>
@endsection
