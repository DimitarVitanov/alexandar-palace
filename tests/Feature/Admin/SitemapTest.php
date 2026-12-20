<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use Illuminate\Support\Facades\URL;

class SitemapTest extends AdminTestCase
{
    public function test_sitemap_lists_public_pages_rooms_and_news(): void
    {
        $room = Room::factory()->create(['slug' => 'deluxe-room', 'is_active' => true]);
        Room::factory()->create(['slug' => 'hidden-room', 'is_active' => false]);
        News::factory()->create(['slug' => 'gala-night', 'is_active' => true, 'published_at' => now()->subDay()]);
        News::factory()->create(['slug' => 'future-news', 'is_active' => true, 'published_at' => now()->addWeek()]);
        News::factory()->create(['slug' => 'draft-news', 'is_active' => false, 'published_at' => now()->subDay()]);

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = $response->getContent();
        $this->assertNotFalse(simplexml_load_string($xml), 'Sitemap must be valid XML');

        $locs = [];
        foreach (simplexml_load_string($xml)->url as $url) {
            $locs[] = (string) $url->loc;
        }

        foreach (['/about', '/rooms', '/restaurant', '/tennis-restaurant', '/congress-center', '/celebrations',
            '/activities', '/gallery', '/news', '/contacts', '/booking', '/amenities'] as $path) {
            $this->assertContains(url($path), $locs, "Missing {$path}");
        }

        $this->assertContains(url('/rooms/deluxe-room'), $locs);
        $this->assertContains(url('/news/gala-night'), $locs);
        $this->assertNotContains(url('/rooms/hidden-room'), $locs);
        $this->assertNotContains(url('/news/future-news'), $locs);
        $this->assertNotContains(url('/news/draft-news'), $locs);
        $this->assertNotContains(url('/congress'), $locs);
        $this->assertNotContains(url('/restaurant-menu'), $locs); // noindex by default

        $this->assertStringNotContainsString(url('/en'), $xml);
        $this->assertStringNotContainsString(url('/mk'), $xml);

        // Every page is listed in each language, with hreflang alternates
        $this->assertContains(url('/about').'?locale=mk', $locs);
        $this->assertContains(url('/rooms/deluxe-room').'?locale=mk', $locs);
        $this->assertNotContains(url('/about').'?locale=en', $locs);
        $this->assertStringContainsString('<xhtml:link rel="alternate" hreflang="mk" href="'.url('/about').'?locale=mk"/>', $xml);
        $this->assertStringContainsString('<xhtml:link rel="alternate" hreflang="x-default" href="'.url('/about').'"/>', $xml);
    }

    public function test_noindex_or_inactive_pages_are_excluded(): void
    {
        Page::create(['slug' => 'gallery', 'title' => ['en' => 'Gallery'], 'noindex' => true, 'is_active' => true]);
        Page::create(['slug' => 'amenities', 'title' => ['en' => 'Amenities'], 'noindex' => false, 'is_active' => false]);

        $xml = $this->get('/sitemap.xml')->getContent();

        $this->assertStringNotContainsString('<loc>'.url('/gallery').'</loc>', $xml);
        $this->assertStringNotContainsString('<loc>'.url('/amenities').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.url('/about').'</loc>', $xml);
    }

    public function test_robots_txt_points_to_sitemap_on_app_url(): void
    {
        $this->assertFileDoesNotExist(public_path('robots.txt'), 'A static robots.txt would shadow the dynamic route.');

        config(['app.url' => 'https://staging.example.com']);
        URL::forceRootUrl('https://staging.example.com');
        URL::forceScheme('https');

        $response = $this->get('/robots.txt')->assertOk();

        $this->assertStringContainsString('text/plain', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Sitemap: https://staging.example.com/sitemap.xml', $response->getContent());
        $this->assertStringContainsString('Disallow: /admin/', $response->getContent());
        $this->assertStringNotContainsString('alexandarpalace.mk', $response->getContent());
    }
}
