<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Http\Response;

/**
 * /sitemap.xml and /robots.txt (both generated from APP_URL).
 */
class SitemapController extends Controller
{
    public function sitemap(SitemapService $sitemap): Response
    {
        return response()
            ->view('sitemap', ['entries' => $sitemap->entries()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(SitemapService $sitemap): Response
    {
        return response($sitemap->robots(), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
