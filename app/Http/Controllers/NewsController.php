<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Setting;
use App\Services\SeoService;
use Inertia\Inertia;

class NewsController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $news = News::published()->active()->latest()->paginate(9);
        $settings = Setting::all()->keyBy('key');
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));

        $breadcrumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'News & Events'],
        ];

        return Inertia::render('News/Index', [
            'news' => $news,
            'seo' => $this->seoService->forPage('news'),
        ]);
    }

    public function show(News $news)
    {
        $settings = Setting::all()->keyBy('key');
        $siteName = $this->getSettingValue($settings, 'site_name', config('app.name'));
        $locale = app()->getLocale();

        $related = News::published()->active()
            ->where('id', '!=', $news->id)
            ->latest()
            ->limit(3)
            ->get();

        $breadcrumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'News & Events', 'url' => route('news.index')],
            ['name' => $this->getTranslatedValue($news->title, $locale) ?: $news->title],
        ];

        return Inertia::render('News/Show', [
            'news' => $news,
            'related' => $related,
            'seo' => $this->seoService->forNews($news),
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
