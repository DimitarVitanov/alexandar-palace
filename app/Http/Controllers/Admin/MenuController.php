<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Support\PublicAsset;
use App\Traits\HandlesBilingualFields;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class MenuController extends Controller
{
    use HandlesBilingualFields;

    private const CATEGORY_TRANSLATABLE = ['name', 'banner_title', 'banner_subtitle', 'banner_description'];

    private const ITEM_TRANSLATABLE = ['name', 'description'];

    private function categoryRules(): array
    {
        return [
            'banner_image' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]
            + $this->translatableRules('name', true, 255)
            + $this->translatableRules('banner_title', false, 255)
            + $this->translatableRules('banner_subtitle', false, 255)
            + $this->translatableRules('banner_description', false, 2000);
    }

    private function itemRules(): array
    {
        return [
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:2048',
            'large_image' => 'nullable|string|max:2048',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]
            + $this->translatableRules('name', true, 255)
            + $this->translatableRules('description', false, 2000);
    }

    private function normalizeImages(array $validated, array $fields): array
    {
        foreach ($fields as $field) {
            if (array_key_exists($field, $validated)) {
                $validated[$field] = PublicAsset::normalize($validated[$field]);
            }
        }

        return $validated;
    }
    public function index()
    {
        $categories = MenuCategory::with('items')->orderBy('sort_order')->get();
        
        return Inertia::render('Admin/Menu/Index', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $this->normalizeImages(
            $this->sanitizeTranslatable($request->validate($this->categoryRules()), self::CATEGORY_TRANSLATABLE),
            ['banner_image']
        );

        $validated['slug'] = Str::slug($validated['name']['en']);
        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['sort_order'] = $validated['sort_order'] ?? MenuCategory::max('sort_order') + 1;

        MenuCategory::create($validated);

        return back()->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, MenuCategory $category)
    {
        $validated = $this->normalizeImages(
            $this->sanitizeTranslatable($request->validate($this->categoryRules()), self::CATEGORY_TRANSLATABLE),
            ['banner_image']
        );

        $validated['slug'] = Str::slug($validated['name']['en']);

        $category->update($validated);

        return back()->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(MenuCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }

    public function storeItem(Request $request, MenuCategory $category)
    {
        $validated = $this->normalizeImages(
            $this->sanitizeTranslatable($request->validate($this->itemRules()), self::ITEM_TRANSLATABLE),
            ['image', 'large_image']
        );

        $validated['menu_category_id'] = $category->id;
        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['sort_order'] = $validated['sort_order'] ?? $category->items()->max('sort_order') + 1;

        MenuItem::create($validated);

        return back()->with('success', 'Menu item created successfully.');
    }

    public function updateItem(Request $request, MenuItem $item)
    {
        $validated = $this->normalizeImages(
            $this->sanitizeTranslatable($request->validate($this->itemRules()), self::ITEM_TRANSLATABLE),
            ['image', 'large_image']
        );

        $item->update($validated);

        return back()->with('success', 'Menu item updated successfully.');
    }

    public function destroyItem(MenuItem $item)
    {
        $item->delete();
        return back()->with('success', 'Menu item deleted successfully.');
    }
}
