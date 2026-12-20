<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\Page;
use App\Models\Setting;
use App\Services\SeoService;
use Inertia\Inertia;

class RestaurantController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $page = Page::with('sections')->where('slug', 'restaurant')->active()->first();
        $settings = Setting::all()->keyBy('key');
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));
        $locale = app()->getLocale();

        $pageTitle = 'À La Carte';
        $pageDescription = 'Experience culinary excellence at Alexandar Palace Hotel restaurant';

        if ($page) {
            $pageTitle = $this->getTranslatedValue($page->title, $locale) ?: $page->title;
            $pageDescription = $this->getTranslatedValue($page->meta_description, $locale) 
                ?: $this->getTranslatedValue($page->content, $locale);
        }

        // Get menu categories with items
        $menuCategories = MenuCategory::with('activeItems')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Restaurant', [
            'page' => $page,
            'sections' => $page?->sections->keyBy('key') ?? collect(),
            'menuCategories' => $menuCategories,
            'seo' => $this->seoService->forPage('restaurant'),
        ]);
    }

    /**
     * Standalone "Menu of the Day" presentation page (/restaurant-menu).
     * Not linked anywhere yet — used to present the layout for approval.
     */
    public function menuOfTheDay()
    {
        $settings = Setting::all()->keyBy('key');
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));
        $locale = app()->getLocale();

        $sections = MenuCategory::with('activeItems')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (MenuCategory $category) => [
                'title' => $category->getLocalizedName($locale),
                'subtitle' => $this->getTranslatedValue($category->banner_subtitle, $locale),
                'items' => $category->activeItems->map(fn ($item) => [
                    'name' => $item->getLocalizedName($locale),
                    'description' => $item->getLocalizedDescription($locale),
                    'price' => $item->price,
                ])->values(),
            ])
            ->filter(fn ($section) => $section['items']->isNotEmpty())
            ->values();

        return Inertia::render('MenuOfTheDay', [
            'sections' => $sections,
            'phone' => $this->getSettingValue($settings, 'contact_phone', ''),
            'seo' => $this->seoService->forPage('restaurant-menu'),
        ]);
    }

    private function getSettingValue($settings, string $key, $default = '')
    {
        $setting = $settings->get($key);
        if (!$setting) return $default;
        
        $value = $setting->value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $default;
        }
        return $value ?? $default;
    }

    private function getTranslatedValue($value, string $locale)
    {
        if (!$value) return null;
        if (is_array($value)) {
            return $value[$locale] ?? $value['en'] ?? null;
        }
        return $value;
    }
}
