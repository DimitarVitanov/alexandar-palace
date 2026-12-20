<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin routes bind News by **id** (routes/admin.php: ->scoped(['news' => 'id'])),
 * while the public site keeps using the slug.
 */
class NewsController extends Controller
{
    use HandlesBilingualFields;

    private const TRANSLATABLE = ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    public function index(): Response
    {
        $news = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (News $item) => [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->getTranslation('title', Locales::fallback()),
                'category' => $item->category,
                'featured_image' => $item->featured_image,
                'image_url' => PublicAsset::url($item->featured_image),
                'published_at' => $item->published_at?->toDateString(),
                'is_active' => $item->is_active,
                'missing_locales' => Locales::missing($item->getTranslations('title')),
                'seo_missing_locales' => Locales::missing($item->getTranslations('meta_description')),
            ]);

        return Inertia::render('Admin/News/Index', [
            'news' => $news,
            'locales' => Locales::options(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/News/Form', [
            'news' => null,
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $news = News::create($validated);

        return redirect()
            ->route('admin.news.edit', $news->id)
            ->with('success', __('News created successfully.'));
    }

    public function edit(News $news): Response
    {
        $data = $this->prepareBilingualData($news, self::TRANSLATABLE);

        return Inertia::render('Admin/News/Form', [
            'news' => [
                'id' => $news->id,
                'slug' => $news->slug,
                'category' => $news->category,
                'featured_image' => $news->featured_image,
                'published_at' => $news->published_at?->toDateString(),
                'is_active' => (bool) $news->is_active,
                'public_url' => route('news.show', $news->slug),
            ] + array_intersect_key($data, array_flip(self::TRANSLATABLE)),
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $news->update($this->validated($request, $news));

        return back()->with('success', __('News updated successfully.'));
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', __('News deleted successfully.'));
    }

    private function validated(Request $request, ?News $news = null): array
    {
        $rules = [
            'slug' => [
                $news ? 'sometimes' : 'required',
                'string',
                'max:191',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('news', 'slug')->ignore($news?->id),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'featured_image' => ['nullable', 'string', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ]
            + $this->translatableRules('title', true, 255)
            + $this->translatableRules('excerpt', false, 1000)
            + $this->translatableRules('content')
            + $this->translatableRules('meta_title', false, 255)
            + $this->translatableRules('meta_description', false, 500)
            + $this->translatableRules('meta_keywords', false, 500);

        $validated = $request->validate($rules, [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and dashes.',
        ]);

        if (array_key_exists('featured_image', $validated)) {
            $validated['featured_image'] = PublicAsset::normalize($validated['featured_image']);
        }

        return $this->sanitizeTranslatable($validated, self::TRANSLATABLE);
    }

    private function categories(): array
    {
        return News::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->merge(['News', 'Events', 'Promotions', 'Announcements'])
            ->unique()
            ->values()
            ->all();
    }
}
