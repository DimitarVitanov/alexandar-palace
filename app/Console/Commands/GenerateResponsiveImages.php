<?php

namespace App\Console\Commands;

use App\Models\News;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Room;
use App\Support\ResponsiveImages;
use Illuminate\Console\Command;

/**
 * Generates resized WebP copies (480–1920 px) of hero-sized images so pages can
 * preload a size that fits the visitor's screen. Safe to re-run: up-to-date
 * variants are skipped. Run after deploying new theme images or after changing
 * room/news/page images in the admin.
 */
class GenerateResponsiveImages extends Command
{
    protected $signature = 'images:responsive
        {paths?* : Image paths relative to public/assets/paradise (default: all hero images)}
        {--force : Regenerate even if the variants are up to date}';

    protected $description = 'Create responsive WebP variants for hero images (theme defaults, rooms, news, pages)';

    /** Hero images used as defaults by the public pages (see App\Support\HeroImage). */
    private const THEME_HEROES = [
        'img/hero-video-poster.webp',
        'img/about-us-modified.webp',
        'img/contact_hero.webp',
        'img/restaurant/restaurant_hero.webp',
        'img/tennis-restaurant/tennis-court-banner.webp',
        'img/congress/kongres-sala-banner.webp',
        'img/celebrations/celebrations-banner.webp',
        'img/spa/DSC_4700-scaled.webp',
        'img/activities/teniszaweb.webp',
    ];

    public function handle(): int
    {
        $paths = $this->argument('paths') ?: $this->defaultPaths();

        foreach ($paths as $path) {
            $widths = ResponsiveImages::generate($path, (bool) $this->option('force'));
            $widths === null
                ? $this->warn("  skipped (missing or unreadable): {$path}")
                : $this->line("  {$path} → ".implode(', ', $widths));
        }

        $this->info('Done. Manifest: '.ResponsiveImages::manifestPath());

        return self::SUCCESS;
    }

    private function defaultPaths(): array
    {
        $fromDb = collect()
            ->merge(Room::pluck('featured_image'))
            ->merge(News::pluck('featured_image'))
            ->merge(Page::pluck('featured_image'))
            ->merge(PageSection::where('key', 'hero')->pluck('image'));

        return collect(self::THEME_HEROES)
            ->merge($fromDb)
            ->map(fn ($p) => ResponsiveImages::normalize($p))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
