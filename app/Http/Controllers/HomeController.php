<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\Page;
use App\Models\Setting;
use App\Services\SeoService;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $page = Page::with('sections')->where('slug', 'home')->first();
        
        if (!$page) {
            $page = Page::create([
                'slug' => 'home',
                'title' => ['en' => 'Home', 'mk' => 'Дома'],
                'is_active' => true,
            ]);
        }

        $settings = Setting::all()->keyBy('key');

        return Inertia::render('Home', [
            'page' => $page,
            'sections' => $page->sections->keyBy('key'),
            'rooms' => Room::active()->with('media')->orderBy('sort_order')->orderBy('id')->get(),
            'news' => News::published()->latest()->limit(3)->get(),
            'testimonials' => Testimonial::active()->latest()->limit(6)->get(),
            'settings' => $settings,
            'seo' => $this->seoService->forPage('home'),
        ]);
    }
}
