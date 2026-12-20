<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    use HandlesBilingualFields;

    private const TRANSLATABLE = ['title', 'description'];

    public function index(): Response
    {
        $items = GalleryItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (GalleryItem $item) => [
                'id' => $item->id,
                'category' => $item->category,
                'image' => $item->image,
                'image_url' => PublicAsset::url($item->image),
                'title' => $item->getTranslation('title', Locales::fallback()),
                'is_active' => $item->is_active,
                'sort_order' => $item->sort_order,
            ]);

        return Inertia::render('Admin/Gallery/Index', [
            'items' => $items,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Gallery/Form', [
            'item' => null,
            'categories' => $this->categories(),
            'nextSortOrder' => (int) GalleryItem::query()->max('sort_order') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        GalleryItem::create($this->validated($request));

        return redirect()->route('admin.gallery.index')->with('success', __('Gallery item created successfully.'));
    }

    public function edit(GalleryItem $gallery): Response
    {
        $data = $this->prepareBilingualData($gallery, self::TRANSLATABLE);

        return Inertia::render('Admin/Gallery/Form', [
            'item' => [
                'id' => $gallery->id,
                'category' => $gallery->category,
                'image' => $gallery->image,
                'sort_order' => (int) $gallery->sort_order,
                'is_active' => (bool) $gallery->is_active,
            ] + array_intersect_key($data, array_flip(self::TRANSLATABLE)),
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $gallery->update($this->validated($request));

        return back()->with('success', __('Gallery item updated successfully.'));
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', __('Gallery item deleted successfully.'));
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['required', 'string', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['boolean'],
        ]
            + $this->translatableRules('title', false, 255)
            + $this->translatableRules('description', false, 2000));

        $validated['image'] = PublicAsset::normalize($validated['image']);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $this->sanitizeTranslatable($validated, self::TRANSLATABLE);
    }

    private function categories(): array
    {
        return GalleryItem::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->merge(['Rooms', 'Restaurant', 'Spa', 'Pool', 'Exterior', 'Events'])
            ->unique()
            ->values()
            ->all();
    }
}
