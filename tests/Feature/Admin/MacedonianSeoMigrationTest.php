<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Support\SeoPages;

class MacedonianSeoMigrationTest extends AdminTestCase
{
    public function test_fills_missing_macedonian_seo_and_replaces_only_untouched_seeded_defaults(): void
    {
        $rooms = Page::create(['slug' => 'rooms', 'title' => ['en' => 'Rooms'], 'meta_title' => ['en' => 'Rooms & Suites', 'mk' => ''], 'is_active' => true]);
        $home = Page::create(['slug' => 'home', 'title' => ['en' => 'Home'], 'meta_description' => ['en' => 'A unique luxury hotel experience.', 'mk' => 'Уникатно луксузно хотелско искуство.'], 'is_active' => true]);
        $about = Page::create(['slug' => 'about', 'title' => ['en' => 'About'], 'meta_description' => ['en' => 'Edited in the admin', 'mk' => 'Уредено во админ'], 'is_active' => true]);

        (require database_path('migrations/2026_12_17_000000_fill_macedonian_page_seo.php'))->up();

        // Values come from the SeoPages registry (current wording)
        $this->assertSame(SeoPages::get('rooms')['title']['mk'], $rooms->fresh()->getTranslations('meta_title')['mk']);
        $this->assertSame('Rooms & Suites', $rooms->fresh()->getTranslations('meta_title')['en']);
        $this->assertSame(SeoPages::get('home')['description']['en'], $home->fresh()->getTranslations('meta_description')['en']);
        $this->assertSame(SeoPages::get('home')['description']['mk'], $home->fresh()->getTranslations('meta_description')['mk']);
        $this->assertSame('Edited in the admin', $about->fresh()->getTranslations('meta_description')['en']);
        $this->assertSame('Уредено во админ', $about->fresh()->getTranslations('meta_description')['mk']);
    }
}
