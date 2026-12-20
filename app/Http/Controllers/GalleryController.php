<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Setting;
use App\Services\SeoService;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $items = GalleryItem::active()->orderBy('sort_order')->get();
        $settings = Setting::all()->keyBy('key');

        return Inertia::render('Gallery', [
            'items' => $items->groupBy('category'),
            'seo' => $this->seoService->forPage('gallery'),
        ]);
    }

}
