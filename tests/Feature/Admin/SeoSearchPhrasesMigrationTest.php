<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Support\SeoPages;

class SeoSearchPhrasesMigrationTest extends AdminTestCase
{
    public function test_replaces_previous_defaults_and_keeps_admin_edits(): void
    {
        $home = Page::create(['slug' => 'home', 'title' => ['en' => 'Home'], 'is_active' => true,
            'meta_title' => ['en' => 'Alexandar Palace - Luxury Hotel & Spa in Skopje', 'mk' => 'Александар Палас - Луксузен хотел и спа во Скопје'],
            'meta_description' => ['en' => 'Luxury hotel in Skopje with elegant rooms and suites, spa and indoor pool, à la carte restaurant, tennis courts and one of the largest congress centers in Macedonia.', 'mk' => '']]);
        $about = Page::create(['slug' => 'about', 'title' => ['en' => 'About'], 'is_active' => true,
            'meta_title' => ['en' => 'About Us - Alexandar Palace', 'mk' => 'За Нас - Александар Палас', 'sr' => 'O nama']]);
        $congress = Page::create(['slug' => 'congress-center', 'title' => ['en' => 'Congress'], 'is_active' => true,
            'meta_title' => ['en' => 'Our congress hall', 'mk' => 'Конгресен центар'],
            'meta_description' => ['en' => 'Edited in the admin', 'mk' => 'Уредено во админ']]);

        (require database_path('migrations/2026_12_20_000000_update_page_seo_search_phrases.php'))->up();

        $home = $home->fresh();
        $this->assertSame(SeoPages::get('home')['title'], array_intersect_key($home->getTranslations('meta_title'), ['en' => 1, 'mk' => 1]));
        $this->assertSame(SeoPages::get('home')['description']['en'], $home->getTranslations('meta_description')['en']);
        $this->assertSame(SeoPages::get('home')['description']['mk'], $home->getTranslations('meta_description')['mk']); // was empty

        $about = $about->fresh()->getTranslations('meta_title');
        $this->assertSame('About Alexandar Palace Hotel in Skopje', $about['en']); // PageSeeder default replaced
        $this->assertSame('За хотелот Александар Палас во Скопје', $about['mk']);
        $this->assertSame('O nama', $about['sr']); // other languages untouched

        $congress = $congress->fresh();
        $this->assertSame('Our congress hall', $congress->getTranslations('meta_title')['en']); // edited: kept
        $this->assertSame('Конгресна сала и конференции во Скопје', $congress->getTranslations('meta_title')['mk']); // old default: replaced
        $this->assertSame('Edited in the admin', $congress->getTranslations('meta_description')['en']);
        $this->assertSame('Уредено во админ', $congress->getTranslations('meta_description')['mk']);
    }

    public function test_new_titles_and_descriptions_fit_search_results(): void
    {
        foreach (SeoPages::all() as $slug => $page) {
            foreach (['en' => 'Alexandar Palace', 'mk' => 'Александар Палас'] as $locale => $siteName) {
                $title = $page['title'][$locale] ?? null;

                if ($title !== null) {
                    $full = str_contains($title, $siteName) ? $title : "{$title} - {$siteName}";
                    $this->assertLessThanOrEqual(60, mb_strlen($full), "{$slug} [{$locale}] title: {$full}");
                }

                if (isset($page['description'][$locale])) {
                    $this->assertLessThanOrEqual(160, mb_strlen($page['description'][$locale]), "{$slug} [{$locale}] description");
                }
            }
        }

        $this->assertStringContainsString('хотел во Скопје', SeoPages::get('home')['title']['mk']);
        $this->assertStringContainsString('Hotel in Skopje', SeoPages::get('home')['title']['en']);
        $this->assertStringContainsString('сместување во Скопје', SeoPages::get('rooms')['title']['mk']);
        $this->assertStringContainsString('Свадбена сала', SeoPages::get('celebrations')['title']['mk']);
        $this->assertStringContainsString('Конгресна сала', SeoPages::get('congress-center')['title']['mk']);
    }
}
