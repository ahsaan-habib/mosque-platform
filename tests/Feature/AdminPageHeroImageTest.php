<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPageHeroImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_remove_clears_a_url_hero_even_though_the_form_resends_the_url(): void
    {
        $url = 'https://images.example.com/mosque.jpg';
        $page = Page::create([
            'title' => 'Koti', 'title_fi' => 'Koti', 'slug' => 'home',
            'hero_title' => 'Moskeija', 'hero_title_fi' => 'Moskeija',
            'hero_image' => $url, 'is_home' => true,
        ]);

        // The edit form keeps the URL field filled in, so it comes back with the checkbox.
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->put(route('admin.pages.update', $page), [
                'title_fi' => 'Koti', 'slug' => 'home', 'hero_title_fi' => 'Moskeija',
                'hero_image' => $url, 'remove_hero_image' => '1', 'is_home' => '1',
            ])
            ->assertSessionHasNoErrors();

        $page->refresh();
        $this->assertNull($page->hero_image);
        $this->assertNull($page->resolved_hero_image_url);
    }
}
