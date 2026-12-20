<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Room;
use App\Services\LlmsTxt;
use App\Services\SitemapService;
use App\Support\SeoPages;
use Illuminate\Support\Facades\Cache;

/**
 * robots.txt groups for the AI crawlers and /llms.txt.
 */
class AiCrawlersTest extends AdminTestCase
{
    public function test_robots_txt_allows_ai_crawlers_and_every_group_repeats_the_disallows(): void
    {
        $response = $this->get('/robots.txt')->assertOk();
        $this->assertSame([], $response->headers->getCookies(), 'robots.txt is served without a session cookie');

        $groups = [];
        foreach (preg_split('/\n\s*\n/', trim($response->getContent())) as $block) {
            $lines = array_values(array_filter(explode("\n", $block), fn ($line) => ! str_starts_with($line, '#')));

            if (str_starts_with($lines[0] ?? '', 'User-agent: ')) {
                $groups[substr($lines[0], 12)] = array_slice($lines, 1);
            }
        }

        $rules = ['Disallow: /admin/', 'Disallow: /login', 'Disallow: /api/', 'Allow: /'];
        $this->assertSame($rules, $groups['*']);
        $this->assertSame('*', array_key_first($groups));

        foreach (['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot',
            'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'CCBot', 'meta-externalagent', 'DuckAssistBot'] as $agent) {
            $this->assertContains($agent, SitemapService::AI_CRAWLERS);
        }

        foreach (SitemapService::AI_CRAWLERS as $agent) {
            $this->assertSame($rules, $groups[$agent] ?? null, "robots.txt group for {$agent}");
        }

        $this->assertStringEndsWith("Sitemap: ".url('/sitemap.xml')."\n", $response->getContent());
    }

    public function test_llms_txt_describes_the_hotel_in_english_and_macedonian_from_the_data(): void
    {
        Room::factory()->create([
            'slug' => 'deluxe', 'name' => ['en' => 'Deluxe Room', 'mk' => 'Делукс соба'], 'square_meters' => 30,
            'max_guests' => 2, 'bed_type' => 'King', 'price_per_night' => 120, 'sort_order' => 1,
        ]);
        Room::factory()->create(['slug' => 'hidden', 'name' => ['en' => 'Hidden Room'], 'is_active' => false]);
        News::factory()->create(['slug' => 'gala', 'title' => ['en' => 'Gala night'], 'published_at' => now()->subDay(), 'is_active' => true]);

        $response = $this->get('/llms.txt')->assertOk();
        $text = $response->getContent();

        $this->assertSame('text/plain; charset=UTF-8', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertSame([], $response->headers->getCookies());

        // H1 + blockquote summary in English and Macedonian (home page SEO description)
        $this->assertStringStartsWith("# Alexandar Palace\n\n> ".SeoPages::get('home')['description']['en']."\n>\n> ".SeoPages::get('home')['description']['mk']."\n", $text);
        $this->assertStringContainsString('Хотел Александар Палас', $text);
        $this->assertStringContainsString('- Phone (reception, Monday to Sunday 24/7): +389 (2) 3092 392', $text);
        $this->assertStringContainsString('info@aleksandarpalace.com.mk', $text);
        $this->assertStringContainsString('Check-in from 14:00, check-out until 11:00', $text);
        $this->assertStringContainsString('Blvd. 8th September No. 15, Skopje, Macedonia (бул. 8-ми Септември бр. 15', $text);

        // Pages in both languages, rooms from the rooms table, news
        $this->assertStringContainsString('## Pages', $text);
        $this->assertStringContainsString('['.SeoPages::get('congress-center')['title']['en'].']('.url('/congress-center').')', $text);
        $this->assertStringContainsString('## Страници на македонски', $text);
        $this->assertStringContainsString('['.SeoPages::get('congress-center')['title']['mk'].']('.url('/congress-center').'?locale=mk)', $text);
        $this->assertStringContainsString('- [Deluxe Room]('.url('/rooms/deluxe').'): 30 m², up to 2 guests, bed: King, from €120 / night — [Делукс соба]('.url('/rooms/deluxe').'?locale=mk)', $text);
        $this->assertStringNotContainsString('Hidden Room', $text);
        $this->assertStringContainsString('[Gala night]('.url('/news/gala').')', $text);
        $this->assertStringContainsString('- Room rates: €120 per night', $text);
        $this->assertStringNotContainsString('/restaurant-menu', $text); // noindex page

        $this->assertTrue(Cache::has(LlmsTxt::CACHE_KEY));
    }

    public function test_ai_assistants_fetching_for_a_user_get_the_default_language_like_crawlers(): void
    {
        // A browser with Accept-Language: mk would get Macedonian (and no IP lookup is attempted for crawlers)
        foreach (['Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; Claude-User/1.0; +Claude-User@anthropic.com)',
            'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko); compatible; ChatGPT-User/1.0',
            'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; Perplexity-User/1.0)'] as $agent) {
            $this->flushSession();

            $html = $this->withHeaders(['User-Agent' => $agent, 'Accept-Language' => 'mk-MK,mk;q=0.9'])->get('/')->assertOk()->getContent();

            $this->assertStringContainsString('<html lang="en"', $html, $agent);
        }

        $this->flushSession();
        $html = $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Macintosh) Safari/605.1.15', 'Accept-Language' => 'mk-MK,mk;q=0.9'])->get('/')->getContent();
        $this->assertStringContainsString('<html lang="mk"', $html);
    }
}
