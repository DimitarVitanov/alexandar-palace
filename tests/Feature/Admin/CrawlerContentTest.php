<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Room;
use App\Services\CrawlerContent;
use App\Support\SeoPages;

/**
 * The text version of each public page in the HTML (partials/crawler-content) for
 * crawlers and AI assistants that don't run JavaScript.
 */
class CrawlerContentTest extends AdminTestCase
{
    private function crawlerContent(string $html): string
    {
        $this->assertMatchesRegularExpression('#<div id="crawler-content" class="crawler-content">.*?</div>#s', $html);
        preg_match('#<div id="crawler-content" class="crawler-content">(.*?)\n</div>#s', $html, $match);

        return $match[1] ?? '';
    }

    private function room(): Room
    {
        return Room::factory()->create([
            'slug' => 'double', 'name' => ['en' => 'Double Room', 'mk' => 'Двокреветна соба'],
            'description' => ['en' => '<p>Bright room with a balcony.</p><p>Second paragraph.</p>', 'mk' => '<p>Светла соба со балкон.</p>'],
            'square_meters' => 28, 'max_guests' => 2, 'bedrooms' => 1, 'bathrooms' => 1, 'bed_type' => 'Double',
            'price_per_night' => 100, 'amenities' => ['wifi', 'pool'], 'sort_order' => 1,
        ]);
    }

    public function test_home_page_has_a_macedonian_text_version_with_rooms_contact_and_links(): void
    {
        $this->room();

        $html = $this->withHeader('User-Agent', 'GPTBot')->get('/?locale=mk')->assertOk()->getContent();
        $content = $this->crawlerContent($html);

        // Hidden by a class rule in <head>, not by `hidden` or an inline style (text extractors skip those)
        $this->assertStringContainsString('<style>.crawler-content{display:none}</style>', strstr($html, '</head>', true));

        $this->assertStringContainsString('<h1>'.e(SeoPages::get('home')['title']['mk']).'</h1>', $content);
        $this->assertStringContainsString('<p>'.e(SeoPages::get('home')['description']['mk']).'</p>', $content);
        $this->assertStringContainsString('<a href="'.url('/rooms/double').'?locale=mk">Двокреветна соба</a>: 28 m², до 2 гости, кревет: Double, од €100 / ноќ', $content);
        $this->assertStringContainsString('<a href="'.url('/congress-center').'?locale=mk">', $content);
        $this->assertStringContainsString('<a href="tel:+38923092392">+389 (2) 3092 392</a>', $content);
        $this->assertStringContainsString('бул. 8-ми Септември бр. 15', $content);
        $this->assertStringContainsString('<a href="'.rtrim(url('/'), '/').'/" hreflang="en" lang="en">English</a>', $content);
        $this->assertStringContainsString('<main>', $content);
    }

    public function test_room_page_lists_the_room_facts_and_amenities(): void
    {
        $this->room();

        $content = $this->crawlerContent($this->get('/rooms/double')->assertOk()->getContent());

        $this->assertStringContainsString('<h1>Double Room</h1>', $content);
        $this->assertStringContainsString('<p>Bright room with a balcony.</p>', $content);
        $this->assertStringContainsString('Price: €100 / night', $content);
        $this->assertStringContainsString('Size: 28 m²', $content);
        $this->assertStringContainsString('Wi-Fi Internet', $content);
        $this->assertStringContainsString('Swimming Pool', $content);
        $this->assertStringContainsString('href="'.url('/booking').'?room=double"', $content);
    }

    public function test_facility_pages_use_the_cms_texts_and_settings(): void
    {
        $congress = $this->crawlerContent($this->get('/congress-center')->assertOk()->getContent());
        $this->assertStringContainsString('<h1>'.e(SeoPages::get('congress-center')['title']['en']).'</h1>', $congress);
        $this->assertStringContainsString('the main hall can be divided into 4 halls', $congress);

        $restaurant = $this->crawlerContent($this->get('/restaurant')->assertOk()->getContent());
        $this->assertStringContainsString('Breakfast: 06:30 – 10:00', $restaurant);
        $this->assertStringContainsString('<a href="tel:+38923092156">+389 2 3092-156</a>', $restaurant);

        $activities = $this->crawlerContent($this->get('/activities?locale=mk')->assertOk()->getContent());
        $this->assertStringContainsString('Тенис Терен', $activities); // courts table
        $this->assertStringContainsString('Работно време: Понеделник – Петок 06:00 – 22:00', $activities); // spa hours setting
    }

    public function test_news_article_text_is_included(): void
    {
        News::factory()->create([
            'slug' => 'gala', 'title' => ['en' => 'Gala night'], 'excerpt' => ['en' => 'A short excerpt.'],
            'content' => ['en' => '<p>First paragraph of the article.</p><p>Second paragraph.</p>'],
            'published_at' => now()->subDay(), 'is_active' => true,
        ]);

        $content = $this->crawlerContent($this->get('/news/gala')->assertOk()->getContent());

        $this->assertStringContainsString('<h1>Gala night</h1>', $content);
        $this->assertStringContainsString('<p>First paragraph of the article.</p>', $content);

        $index = $this->crawlerContent($this->get('/news')->assertOk()->getContent());
        $this->assertStringContainsString('<a href="'.url('/news/gala').'">Gala night</a>', $index);
    }

    public function test_admin_pages_have_no_text_version(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin')->getContent();

        $this->assertStringNotContainsString('crawler-content', $html);
        $this->assertNull(app(CrawlerContent::class)->forPage('Admin/Dashboard', []));
    }

    public function test_unknown_pages_and_odd_props_still_get_a_summary(): void
    {
        $summary = app(CrawlerContent::class)->forPage('Rooms/Show', ['room' => 'not-an-array', 'seo' => ['title' => 'Fallback title']]);

        $this->assertSame('Fallback title', $summary['heading']);
        $this->assertNotEmpty($summary['links']);
    }
}
