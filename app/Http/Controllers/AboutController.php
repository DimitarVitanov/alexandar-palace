<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Testimonial;
use App\Models\Setting;
use Inertia\Inertia;

class AboutController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();
        
        $page = Page::where('slug', 'about')->first();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $settings = Setting::all()->keyBy('key');
        
        // Fetch all about page sections
        $sections = PageSection::where('page_id', $page?->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('key')
            ->map(function ($section) use ($locale) {
                return [
                    'title' => $section->getTranslation('title', $locale),
                    'subtitle' => $section->getTranslation('subtitle', $locale),
                    'content' => $section->getTranslation('content', $locale),
                    'image' => $section->image,
                    'data' => $section->data,
                ];
            });

        return Inertia::render('About', [
            'page' => $page,
            'sections' => $sections,
            'testimonials' => $testimonials,
            'settings' => $settings,
            'seo' => app(SeoService::class)->forPage('about'),
        ]);
    }
}
