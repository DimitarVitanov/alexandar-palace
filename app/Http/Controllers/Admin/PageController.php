<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Support\SeoPages;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Pages are route-bound by slug (Page::getRouteKeyName()).
 */
class PageController extends Controller
{
    use HandlesBilingualFields;

    private const TRANSLATABLE = ['title', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    public function index(): Response
    {
        $pages = Page::withCount('sections')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Page $page) => [
                'id' => $page->id,
                'slug' => $page->slug,
                'title' => $page->getTranslation('title', Locales::fallback()),
                'sections_count' => $page->sections_count,
                'is_active' => $page->is_active,
                'is_system' => SeoPages::has($page->slug),
                'public_url' => SeoPages::url($page->slug),
                'missing_locales' => Locales::missing($page->getTranslations('title')),
            ]);

        return Inertia::render('Admin/Pages/Index', [
            'pages' => $pages,
            'locales' => Locales::options(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Pages/Form', ['page' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = Page::create($this->validated($request));

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', __('Page created successfully.'));
    }

    public function edit(Page $page): Response
    {
        return Inertia::render('Admin/Pages/Form', [
            'page' => $this->present($page),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($this->validated($request, $page));

        return back()->with('success', __('Page updated successfully.'));
    }

    public function destroy(Page $page): RedirectResponse
    {
        if (SeoPages::has($page->slug)) {
            return back()->with('error', __('This page belongs to a fixed website route and cannot be deleted. Deactivate it or edit its content instead.'));
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', __('Page deleted successfully.'));
    }

    private function present(Page $page): array
    {
        $data = $this->prepareBilingualData($page, self::TRANSLATABLE);

        return [
            'id' => $page->id,
            'slug' => $page->slug,
            'featured_image' => $page->featured_image,
            'meta_image' => $page->meta_image,
            'canonical_url' => $page->canonical_url,
            'noindex' => (bool) $page->noindex,
            'is_active' => (bool) $page->is_active,
            'is_system' => SeoPages::has($page->slug),
            'public_url' => SeoPages::url($page->slug),
            'sections_count' => $page->sections()->count(),
        ] + array_intersect_key($data, array_flip(self::TRANSLATABLE));
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        // The slug is immutable after creation (public routes depend on it), so it
        // is only validated - and therefore only saved - on create.
        $rules = ($page ? [] : [
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:pages,slug'],
        ]) + [
            'featured_image' => ['nullable', 'string', 'max:2048'],
            'meta_image' => ['nullable', 'string', 'max:2048'],
            'canonical_url' => ['nullable', 'string', 'max:2048', 'regex:#^(https?://|/)#i'],
            'noindex' => ['boolean'],
            'is_active' => ['boolean'],
        ]
            + $this->translatableRules('title', true, 255)
            + $this->translatableRules('content')
            + $this->translatableRules('meta_title', false, 255)
            + $this->translatableRules('meta_description', false, 500)
            + $this->translatableRules('meta_keywords', false, 500);

        $validated = $request->validate($rules, [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and dashes.',
            'canonical_url.regex' => 'The canonical URL must be absolute (https://...) or start with "/".',
        ]);

        foreach (['featured_image', 'meta_image'] as $field) {
            if (array_key_exists($field, $validated)) {
                $validated[$field] = PublicAsset::normalize($validated[$field]);
            }
        }

        return $this->sanitizeTranslatable($validated, self::TRANSLATABLE);
    }
}
