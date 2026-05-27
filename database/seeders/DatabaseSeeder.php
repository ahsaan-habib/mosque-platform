<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\Notice;
use App\Models\Page;
use App\Models\PrayerPosterTemplate;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── Mosque identity from config/mosque.php (env overrides) ────────────
        $mosqueName    = config('mosque.name', 'Your Mosque');
        $mosqueLoc     = config('mosque.location', 'City, Country');
        $adminEmail    = config('mosque.admin_email', 'admin@mosque.local');
        $adminName     = config('mosque.admin_name', 'Mosque Admin');
        $adminPassword = config('mosque.admin_password', 'password');

        // ── Admin user ────────────────────────────────────────────────────────
        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name'     => $adminName,
                'is_admin' => true,
                'password' => $adminPassword,
            ]
        );

        // ── Site settings ─────────────────────────────────────────────────────
        SiteSetting::query()->updateOrCreate(['id' => 1], [
            'site_name'     => $mosqueName,
            'hero_tagline'  => 'Prayer, learning, and community — all in one place.',
            'location'      => $mosqueLoc,
            'contact_email' => config('mosque.contact_email', $adminEmail),
            'contact_phone' => config('mosque.contact_phone', ''),
            'address'       => config('mosque.address', $mosqueLoc),
            'about_text'    => 'A welcoming mosque space for daily salah, Quran study, youth gatherings, family events, and community support.',
            'livestream_url'         => 'https://www.youtube.com/',
            'donation_url'           => 'https://www.paypal.com/',
            'donation_section_title' => 'Support the masjid and those in need',
            'donation_section_text'  => 'Your zakat, sadaqah, and general donations help maintain the mosque, sustain community programs, and support families who need urgent relief.',
            'donation_page_title'    => 'Give for the masjid, zakat, sadaqah, and community care',
            'donation_page_text'     => 'Every sincere contribution helps strengthen worship, learning, and compassionate service. Donations can support masjid needs, charitable work, and distributions to people in hardship according to the intended purpose written by the donor.',
            'donation_account_number'   => '',
            'donation_reference_notice' => 'When making the transfer, please mention "Zakat", "Sadaqah", or another intended donation purpose in the message/reference field so the mosque can identify it and distribute it correctly.',
            'donation_hadith_arabic'    => 'مَا نَقَصَتْ صَدَقَةٌ مِنْ مَالٍ',
            'donation_hadith_source'    => 'Sahih Muslim',
            'donation_tafsir'           => 'This hadith teaches that wealth given sincerely for Allah is never truly diminished. Charity brings blessing, purifies the heart from attachment, and opens a path for mercy to reach others. Supporting the masjid and helping the needy are among the strongest forms of ongoing community benefit.',
            'map_section_title' => 'Visit the mosque',
            'map_section_text'  => 'Use the map below to find the mosque quickly and open directions on your phone or browser.',
            'map_link'          => 'https://maps.google.com/',
            'map_embed_url'     => null,
            'social_links'      => [
                ['label' => 'Facebook',  'url' => 'https://facebook.com'],
                ['label' => 'YouTube',   'url' => 'https://youtube.com'],
                ['label' => 'WhatsApp',  'url' => 'https://whatsapp.com'],
            ],
        ]);

        // ── Homepage page record ──────────────────────────────────────────────
        Page::query()->updateOrCreate(['slug' => 'home'], [
            'title'          => 'Home',
            'hero_title'     => $mosqueName,
            'hero_subtitle'  => 'A calm, modern digital home for prayer times, notices, events, and community life.',
            'excerpt'        => 'Stay connected to every prayer, every event, and every announcement from the masjid.',
            'body'           => "Welcome to the digital home of {$mosqueName}.\n\nThis platform keeps the community informed with upcoming events, important notices, announcements, and a daily prayer timetable that can be updated by the admin team.",
            'hero_image'     => 'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1400&q=80',
            'primary_cta_text'   => 'View Announcements',
            'primary_cta_link'   => '/announcements',
            'secondary_cta_text' => 'Explore Events',
            'secondary_cta_link' => '/events',
            'highlights'         => ['Daily salah updates', 'Family-friendly events', 'We are together as a community'],
            'is_home'            => true,
        ]);

        // ── Sample notice ─────────────────────────────────────────────────────
        Notice::query()->updateOrCreate(['title' => 'Welcome to the mosque community portal'], [
            'summary'       => 'This portal keeps you informed about prayer times, events, and mosque news.',
            'content'       => 'The Prophet Muhammad (peace be upon him) said: "The best of people are those who are most beneficial to people." (Al-Tabarani)',
            'publish_date'  => now()->subDays(1)->toDateString(),
            'expires_at'    => now()->addDays(30)->toDateString(),
            'is_featured'   => true,
            'is_active'     => true,
        ]);

        // ── Sample announcement ───────────────────────────────────────────────
        Announcement::query()->updateOrCreate(['title' => 'Community website launched'], [
            'summary'      => 'The mosque now has a unified portal for notices, prayer times, and event updates.',
            'content'      => 'Admin users can update all homepage sections, create announcements, and manage the prayer schedule through the admin panel at /admin.',
            'publish_date' => now()->toDateString(),
            'is_featured'  => true,
            'is_active'    => true,
        ]);

        // ── Sample event ──────────────────────────────────────────────────────
        Event::query()->updateOrCreate(['title' => 'Community Gathering'], [
            'summary'  => 'Join us for a special community gathering with food, prayer, and learning.',
            'content'  => 'This event will include a short lecture and group discussion. It is a great opportunity to connect with others in the community, share a meal, and reflect together.',
            'location' => 'The Mosque',
            'starts_at' => now()->addDays(7)->setTime(18, 30),
            'ends_at'   => now()->addDays(7)->setTime(21, 0),
            'is_featured' => true,
            'is_active'   => true,
        ]);

        // ── Sample gallery photos ─────────────────────────────────────────────
        foreach ([
            ['Prayer Hall',          'A warm and welcoming prayer area.',                                          'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=900&q=80', 1],
            ['Mihrab View',          'Clean lines and calm atmosphere before Maghrib.',                            'https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=900&q=80', 2],
            ['Community Gathering',  'Families joining for a shared program.',                                     'https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=900&q=80', 3],
        ] as [$title, $caption, $url, $sort]) {
            GalleryPhoto::query()->updateOrCreate(['title' => $title], [
                'caption'    => $caption,
                'image_url'  => $url,
                'sort_order' => $sort,
                'is_active'  => true,
            ]);
        }

        // ── Prayer times (optional — run only if workbook is present) ─────────
        $this->call(PrayerTimingSeeder::class);

        // ── Default prayer poster template ────────────────────────────────────
        PrayerPosterTemplate::query()->updateOrCreate(['name' => 'Monthly prayer poster'], [
            'title'         => 'Monthly Prayer Timetable',
            'subtitle'      => 'Printable mosque prayer time poster',
            'location_text' => '{ ' . $mosqueLoc . ' }',
            'date_text'     => now()->format('Y. m. d'),
            'footer_text'   => 'Optional columns can be used for Hijri dates, Eid notes, or any special mosque updates.',
            'start_date'    => now()->startOfMonth()->toDateString(),
            'end_date'      => now()->endOfMonth()->toDateString(),
            'columns'       => \App\Support\PrayerPosterBuilder::defaultColumns(),
            'header_background_color' => '#67c587',
            'header_text_color'       => '#111827',
            'body_text_color'         => '#111827',
            'accent_text_color'       => '#d92222',
            'border_color'            => '#6b7280',
        ]);
    }
}
