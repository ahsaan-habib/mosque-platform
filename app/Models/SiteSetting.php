<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    use HasLocalizedFields;

    protected $fillable = [
        'site_name',
        'site_name_fi',
        'site_name_en',
        'hero_tagline',
        'hero_tagline_fi',
        'hero_tagline_en',
        'location',
        'location_fi',
        'location_en',
        'contact_email',
        'contact_phone',
        'address',
        'address_fi',
        'address_en',
        'about_text',
        'about_text_fi',
        'about_text_en',
        'logo_path',
        'donation_image_path',
        'live_prayer_background_path',
        'livestream_url',
        'donation_url',
        'donation_section_title',
        'donation_section_title_fi',
        'donation_section_title_en',
        'donation_section_text',
        'donation_section_text_fi',
        'donation_section_text_en',
        'donation_page_title',
        'donation_page_title_fi',
        'donation_page_title_en',
        'donation_page_text',
        'donation_page_text_fi',
        'donation_page_text_en',
        'donation_account_number',
        'donation_reference_notice',
        'donation_reference_notice_fi',
        'donation_reference_notice_en',
        'donation_hadith_arabic',
        'donation_hadith_source',
        'donation_hadith_source_fi',
        'donation_hadith_source_en',
        'donation_tafsir',
        'donation_tafsir_fi',
        'donation_tafsir_en',
        'map_section_title',
        'map_section_title_fi',
        'map_section_title_en',
        'map_section_text',
        'map_section_text_fi',
        'map_section_text_en',
        'map_link',
        'map_embed_url',
        'social_links',
    ];

    protected $appends = ['resolved_logo_url', 'resolved_donation_image_url', 'resolved_live_prayer_background_url'];

    protected function casts(): array
    {
        return [
            'social_links' => AsArrayObject::class,
        ];
    }

    public function getResolvedLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : asset('branding/mosque-logo.png');
    }

    public function getResolvedDonationImageUrlAttribute(): ?string
    {
        return $this->donation_image_path
            ? Storage::disk('public')->url($this->donation_image_path)
            : 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=1200&q=80';
    }

    public function getResolvedLivePrayerBackgroundUrlAttribute(): string
    {
        return $this->live_prayer_background_path
            ? Storage::disk('public')->url($this->live_prayer_background_path)
            : 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?auto=format&fit=crop&w=1400&q=80';
    }
}
