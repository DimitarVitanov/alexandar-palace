<?php

namespace App\Services;

use App\Models\News;
use App\Models\Room;
use App\Support\SeoPages;

/**
 * Builds the sitemap entries from the public-pages registry (App\Support\SeoPages),
 * active rooms and published news. Pages marked "noindex" in Admin -> SEO are skipped.
 *
 * Every page is listed once per language (the default language at its plain URL,
 * the others with ?locale=xx) with hreflang alternates, so search engines index
 * the Macedonian and other translations, not just English.
 */
class SitemapService
{
    /** Paths no crawler should visit. */
    public const DISALLOW = ['/admin/', '/login', '/api/'];

    /**
     * User agents of the AI crawlers (late 2026): OpenAI, Anthropic, Perplexity,
     * Google Gemini (Google-Extended), Apple, Microsoft Bing/Copilot, DuckDuckGo,
     * Meta, Amazon, Mistral and Common Crawl.
     */
    public const AI_CRAWLERS = [
        'OAI-SearchBot', 'ChatGPT-User', 'GPTBot', 'OAI-AdsBot',
        'Claude-SearchBot', 'Claude-User', 'ClaudeBot',
        'PerplexityBot', 'Perplexity-User',
        'Google-Extended',
        'Applebot', 'Applebot-Extended',
        'Bingbot',
        'DuckAssistBot',
        'meta-externalagent', 'meta-externalfetcher',
        'Amazonbot',
        'MistralAI-User',
        'CCBot',
    ];

    public function __construct(private SeoService $seo)
    {
    }

    /**
     * @return array<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string, alternates: array<string, string>}>
     */
    public function entries(): array
    {
        $entries = [];

        foreach ($this->pageEntries() as $entry) {
            $alternates = $this->seo->alternateUrls($entry['loc']);

            foreach ($alternates as $url) {
                $entries[] = ['loc' => $url, 'alternates' => $alternates] + $entry;
            }
        }

        return $entries;
    }

    /**
     * @return array<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    private function pageEntries(): array
    {
        $entries = [];

        foreach ($this->seo->indexablePages() as $slug => $page) {
            $definition = SeoPages::get($slug);

            $entries[] = [
                'loc' => SeoPages::url($slug),
                'lastmod' => $page?->updated_at?->toW3cString(),
                'changefreq' => $definition['changefreq'],
                'priority' => $definition['priority'],
            ];
        }

        foreach (Room::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'slug', 'updated_at']) as $room) {
            $entries[] = [
                'loc' => route('rooms.show', $room),
                'lastmod' => $room->updated_at?->toW3cString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $news = News::query()
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get(['id', 'slug', 'updated_at', 'published_at']);

        foreach ($news as $article) {
            $entries[] = [
                'loc' => route('news.show', $article),
                'lastmod' => $article->updated_at?->toW3cString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        return $entries;
    }

    /**
     * robots.txt: the same rules for every crawler, plus a group per AI search /
     * assistant / training crawler that explicitly allows it. A crawler obeys only
     * its most specific group, so every group repeats the disallowed paths.
     */
    public function robots(): string
    {
        $group = fn (string $agent) => ["User-agent: {$agent}", ...array_map(fn (string $path) => "Disallow: {$path}", self::DISALLOW), 'Allow: /', ''];

        return implode("\n", [
            ...$group('*'),
            '# AI search, assistant and training crawlers: allowed, with the same rules',
            ...collect(self::AI_CRAWLERS)->flatMap($group)->all(),
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);
    }
}
