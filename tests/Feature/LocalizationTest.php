<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // These tests describe a Finnish-first install with English as second language.
        config(['mosque.locales' => ['fi', 'en'], 'app.locale' => 'fi']);
    }

    public function test_public_site_defaults_to_finnish(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Etusivu');
        $response->assertDontSee('Home');
    }

    public function test_language_switch_persists_across_requests(): void
    {
        $this->withoutVite();

        $this->post(route('language.switch'), [
            'locale' => 'en',
            'redirect_to' => '/',
        ])->assertRedirect('/');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Home');
        $response->assertDontSee('Etusivu');
    }

    public function test_public_page_uses_english_content_when_available(): void
    {
        $this->withoutVite();

        Page::query()->create([
            'title' => 'Legacy Title',
            'title_fi' => 'Suomenkielinen sivu',
            'title_en' => 'English page',
            'slug' => 'about',
            'hero_title' => 'Legacy Hero',
            'hero_title_fi' => 'Suomenkielinen otsikko',
            'hero_title_en' => 'English heading',
        ]);

        $this->withSession(['locale' => 'en']);

        $response = $this->get('/pages/about');

        $response->assertOk();
        $response->assertSee('English heading');
        $response->assertDontSee('Suomenkielinen otsikko');
    }

    public function test_public_page_falls_back_to_finnish_when_english_is_missing(): void
    {
        $this->withoutVite();

        Page::query()->create([
            'title' => 'Legacy Title',
            'title_fi' => 'Suomenkielinen sivu',
            'slug' => 'services',
            'hero_title' => 'Legacy Hero',
            'hero_title_fi' => 'Suomenkielinen otsikko',
        ]);

        $this->withSession(['locale' => 'en']);

        $response = $this->get('/pages/services');

        $response->assertOk();
        $response->assertSee('Suomenkielinen otsikko');
    }

    public function test_admin_can_store_bilingual_page_content(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title_fi' => 'Etusivu',
            'title_en' => 'Homepage',
            'slug' => 'home-custom',
            'hero_title_fi' => 'Tervetuloa',
            'hero_title_en' => 'Welcome',
            'hero_subtitle_fi' => 'Suomenkielinen teksti',
            'hero_subtitle_en' => 'English copy',
            'excerpt_fi' => 'Lyhyt kuvaus',
            'excerpt_en' => 'Short summary',
            'body_fi' => '<p>Fi body</p>',
            'body_en' => '<p>En body</p>',
            'primary_cta_text_fi' => 'Lue lisää',
            'primary_cta_text_en' => 'Read more',
            'primary_cta_link' => '/notices',
            'secondary_cta_text_fi' => 'Yhteystiedot',
            'secondary_cta_text_en' => 'Contact',
            'secondary_cta_link' => '/events',
            'highlights_fi' => "Kohta 1\nKohta 2",
            'highlights_en' => "Point 1\nPoint 2",
            'is_home' => '0',
        ])->assertRedirect();

        $page = Page::query()->where('slug', 'home-custom')->firstOrFail();

        $this->assertSame('Etusivu', $page->title_fi);
        $this->assertSame('Homepage', $page->title_en);
        $this->assertSame('Tervetuloa', $page->hero_title_fi);
        $this->assertSame('Welcome', $page->hero_title_en);
    }
}
