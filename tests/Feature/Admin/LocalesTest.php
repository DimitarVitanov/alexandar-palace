<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Support\Locales;

class LocalesTest extends AdminTestCase
{
    public function test_config_lists_the_five_site_locales(): void
    {
        $this->assertSame(['en', 'mk', 'sr', 'tr', 'sq'], Locales::all());
        $this->assertSame('en', Locales::fallback());
    }

    public function test_admin_js_locales_match_config(): void
    {
        $js = file_get_contents(resource_path('js/Components/Admin/locales.js'));
        preg_match_all("/code: '([a-z]{2})'/", $js, $matches);

        $this->assertSame(Locales::all(), $matches[1]);
    }

    public function test_translation_maps_accept_new_locales_and_fall_back_to_english(): void
    {
        $this->assertTrue(Locales::isMap(['en' => 'Hi', 'sq' => 'Përshëndetje']));
        $this->assertFalse(Locales::isMap(['en' => 'Hi', 'icon' => 'x']));

        $this->assertSame('Hi', Locales::resolve(['en' => 'Hi', 'tr' => ''], 'tr'));
        $this->assertSame('Merhaba', Locales::resolve(['en' => 'Hi', 'tr' => 'Merhaba'], 'tr'));
        $this->assertSame(['en' => 'Plain', 'mk' => '', 'sr' => '', 'tr' => '', 'sq' => ''], Locales::normalize('Plain'));
        // Legacy double-encoded JSON string
        $this->assertSame('Дома', Locales::resolve(json_encode(json_encode(['en' => 'Home', 'mk' => 'Дома'])), 'mk'));
    }

    public function test_model_attributes_resolve_all_locales_and_legacy_rows(): void
    {
        $page = Page::create([
            'slug' => 'test-page',
            'title' => ['en' => 'Home', 'mk' => 'Дома', 'sq' => 'Kryefaqja'],
            'is_active' => true,
        ]);

        app()->setLocale('sq');
        $this->assertSame('Kryefaqja', $page->fresh()->title);
        $this->assertSame('Kryefaqja', $page->fresh()->toArray()['title']);

        app()->setLocale('sr');
        $this->assertSame('Home', $page->fresh()->title); // fallback to en
        $this->assertSame('Home', $page->fresh()->toArray()['title']);

        $this->assertSame(['en' => 'Home', 'mk' => 'Дома', 'sr' => '', 'tr' => '', 'sq' => 'Kryefaqja'], $page->fresh()->getTranslations('title'));
    }
}
