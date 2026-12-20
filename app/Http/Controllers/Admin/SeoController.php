<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Services\SeoService;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Support\SeoPages;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin -> SEO: one place to edit meta title / description / keywords (per
 * locale), share image, noindex and canonical for every public page.
 * Data lives in the `pages` table (one row per public page, keyed by slug).
 */
class SeoController extends Controller
{
    use HandlesBilingualFields;

    private const FIELDS = ['meta_title', 'meta_description', 'meta_keywords'];

    public function index(): Response
    {
        $rows = Page::query()->get()->keyBy('slug');

        $pages = collect(SeoPages::all())
            ->map(fn (array $definition, string $slug) => $this->summary($slug, $definition['label'], $rows->get($slug), true))
            ->values();

        // Custom CMS pages (not one of the fixed public routes) are listed too.
        $custom = $rows
            ->reject(fn (Page $page) => SeoPages::has($page->slug))
            ->map(fn (Page $page) => $this->summary($page->slug, (string) $page->getTranslation('title', Locales::fallback()), $page, false))
            ->values();

        $rooms = Room::query()->orderBy('sort_order')->get()->map(fn (Room $room) => [
            'id' => $room->id,
            'label' => $room->getTranslation('name', Locales::fallback()),
            'edit_url' => route('admin.rooms.edit', $room),
            'public_url' => route('rooms.show', $room),
            'locales' => $this->completeness($room->getTranslations('meta_title'), $room->getTranslations('meta_description')),
        ]);

        $news = News::query()->orderByDesc('published_at')->limit(50)->get()->map(fn (News $article) => [
            'id' => $article->id,
            'label' => $article->getTranslation('title', Locales::fallback()),
            'edit_url' => route('admin.news.edit', $article->id),
            'public_url' => route('news.show', $article->slug),
            'locales' => $this->completeness($article->getTranslations('meta_title'), $article->getTranslations('meta_description')),
        ]);

        return Inertia::render('Admin/Seo/Index', [
            'pages' => $pages->concat($custom)->values(),
            'rooms' => $rooms,
            'news' => $news,
            'locales' => Locales::options(),
            'settingsUrl' => route('admin.settings.index').'?group=seo',
            'sitemapUrl' => route('sitemap'),
            'robotsUrl' => route('robots'),
        ]);
    }

    public function edit(string $slug, SeoService $seo): Response
    {
        $definition = SeoPages::get($slug);
        $page = Page::query()->where('slug', $slug)->first();

        abort_if(! $definition && ! $page, 404);

        $data = $page
            ? $this->prepareBilingualData($page, self::FIELDS)
            : array_fill_keys(self::FIELDS, Locales::emptyMap());

        $defaults = [];

        foreach (['meta_title' => 'title', 'meta_description' => 'description', 'meta_keywords' => 'keywords'] as $field => $key) {
            $defaults[$field] = Locales::normalize($definition[$key] ?? []);
        }

        return Inertia::render('Admin/Seo/Edit', [
            'page' => [
                'slug' => $slug,
                'label' => $definition['label'] ?? (string) $page?->getTranslation('title', Locales::fallback()),
                'exists' => (bool) $page,
                'is_system' => (bool) $definition,
                'public_url' => SeoPages::url($slug) ?? url('/'.$slug),
                'meta_image' => $page?->meta_image,
                'featured_image' => $page?->featured_image,
                'canonical_url' => $page?->canonical_url,
                'noindex' => $page ? (bool) $page->noindex : (bool) ($definition['noindex'] ?? false),
                'content_edit_url' => $page ? route('admin.pages.edit', $page) : null,
            ] + array_intersect_key($data, array_flip(self::FIELDS)),
            'defaults' => $defaults + [
                'image' => PublicAsset::url($definition['image'] ?? null) ?? $seo->defaultImage(),
            ],
            'locales' => Locales::options(),
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $definition = SeoPages::get($slug);
        $page = Page::query()->where('slug', $slug)->first();

        abort_if(! $definition && ! $page, 404);

        $validated = $request->validate([
            'meta_image' => ['nullable', 'string', 'max:2048'],
            'canonical_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/)#i'],
            'noindex' => ['boolean'],
        ]
            + $this->translatableRules('meta_title', false, 255)
            + $this->translatableRules('meta_description', false, 500)
            + $this->translatableRules('meta_keywords', false, 500), [
                'canonical_url.regex' => 'The canonical URL must be absolute (https://...) or start with "/".',
            ]);

        $validated = $this->sanitizeTranslatable($validated, self::FIELDS);
        $validated['meta_image'] = PublicAsset::normalize($validated['meta_image'] ?? null);
        $validated['canonical_url'] = filled($validated['canonical_url'] ?? null) ? trim($validated['canonical_url']) : null;
        $validated['noindex'] = (bool) ($validated['noindex'] ?? false);

        if (! $page) {
            $page = new Page([
                'slug' => $slug,
                'title' => $definition['name'] ?? ['en' => $definition['label'] ?? $slug],
                'is_active' => true,
                'sort_order' => (int) Page::query()->max('sort_order') + 1,
            ]);
        }

        $page->fill($validated)->save();

        return back()->with('success', 'SEO saved for "'.($definition['label'] ?? $slug).'".');
    }

    private function summary(string $slug, string $label, ?Page $page, bool $isSystem): array
    {
        $titles = $page ? $page->getTranslations('meta_title') : Locales::emptyMap();
        $descriptions = $page ? $page->getTranslations('meta_description') : Locales::emptyMap();

        return [
            'slug' => $slug,
            'label' => $label,
            'path' => SeoPages::get($slug)['path'] ?? '/'.$slug,
            'public_url' => SeoPages::url($slug) ?? url('/'.$slug),
            'exists' => (bool) $page,
            'is_system' => $isSystem,
            'noindex' => $page ? (bool) $page->noindex : (bool) (SeoPages::get($slug)['noindex'] ?? false),
            'has_image' => (bool) ($page?->meta_image),
            'canonical_override' => (bool) ($page?->canonical_url),
            'locales' => $this->completeness($titles, $descriptions),
            'edit_url' => route('admin.seo.edit', $slug),
        ];
    }

    /**
     * Per-locale status: complete (title + description) | partial | missing.
     */
    private function completeness(array $titles, array $descriptions): array
    {
        $status = [];

        foreach (Locales::all() as $locale) {
            $hasTitle = trim($titles[$locale] ?? '') !== '';
            $hasDescription = trim($descriptions[$locale] ?? '') !== '';

            $status[$locale] = $hasTitle && $hasDescription ? 'complete' : (($hasTitle || $hasDescription) ? 'partial' : 'missing');
        }

        return $status;
    }
}
