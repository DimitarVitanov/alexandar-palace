<?php

namespace App\Services;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Support\SeoPages;
use Illuminate\Support\Facades\Route;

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
        $pages = Page::query()->whereIn('slug', SeoPages::slugs())->get()->keyBy('slug');

        foreach (SeoPages::all() as $slug => $definition) {
            /** @var Page|null $page */
            $page = $pages->get($slug);

            if (! $definition['sitemap'] || ! Route::has($definition['route'])) {
                continue;
            }

            if ($page && ($page->noindex || ! $page->is_active)) {
                continue;
            }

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

    public function robots(): string
    {
        return implode("\n", [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /api/',
            'Allow: /',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);
    }
}
