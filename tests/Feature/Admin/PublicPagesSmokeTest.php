<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Room;
use Database\Seeders\CmsDefaultsSeeder;

/**
 * The CMS changes (5-locale Translatable, SeoService, settings) must not break
 * any public page, in any locale.
 */
class PublicPagesSmokeTest extends AdminTestCase
{
    public function test_public_pages_render_in_every_locale_after_cms_defaults(): void
    {
        $this->seed(CmsDefaultsSeeder::class);
        $room = Room::factory()->create(['slug' => 'deluxe', 'meta_title' => ['en' => 'Deluxe', 'sq' => 'Deluxe SQ']]);
        $news = News::factory()->create(['slug' => 'gala', 'published_at' => now()->subDay(), 'is_active' => true]);

        $paths = ['/', '/about', '/rooms', '/rooms/deluxe', '/restaurant', '/restaurant-menu', '/tennis-restaurant',
            '/congress-center', '/celebrations', '/activities', '/gallery', '/news', '/news/gala', '/contacts',
            '/booking', '/amenities', '/sitemap.xml', '/robots.txt'];

        foreach (['en', 'mk', 'sr', 'tr', 'sq'] as $locale) {
            $this->withSession(['locale' => $locale, 'locale_set_by_user' => true]);

            foreach ($paths as $path) {
                $response = $this->get($path);
                $this->assertSame(200, $response->status(), "GET {$path} [{$locale}] returned {$response->status()}");
            }
        }

        $this->assertNotNull($room);
        $this->assertNotNull($news);
    }
}
