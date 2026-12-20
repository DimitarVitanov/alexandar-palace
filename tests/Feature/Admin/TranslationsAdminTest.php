<?php

namespace Tests\Feature\Admin;

use App\Models\Translation;
use App\Services\TranslationSync;
use Inertia\Testing\AssertableInertia as Assert;

class TranslationsAdminTest extends AdminTestCase
{
    public function test_snapshot_matches_messages_js_locales(): void
    {
        $defaults = app(TranslationSync::class)->defaults();

        $this->assertSame(['en', 'mk', 'sr', 'tr', 'sq'], array_keys($defaults));
        $this->assertSame('Home', $defaults['en']['nav']['home']);
        $this->assertNotEmpty($defaults['sq']['nav']['home']);
    }

    public function test_sync_imports_all_five_locales_without_overwriting_edits(): void
    {
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Start']);

        $this->actingAs($this->admin())->post('/admin/translations/sync')->assertRedirect('/admin/translations');

        foreach (['en', 'mk', 'sr', 'tr', 'sq'] as $locale) {
            $this->assertDatabaseHas('translations', ['group' => 'nav', 'key' => 'rooms', 'locale' => $locale]);
        }

        // Existing (edited) values are kept
        $this->assertSame('Start', Translation::where(['group' => 'nav', 'key' => 'home', 'locale' => 'en'])->value('value'));

        $count = Translation::count();
        $this->actingAs($this->admin())->post('/admin/translations/sync');
        $this->assertSame($count, Translation::count(), 'Sync must be idempotent');

        // Overwrite mode restores the defaults
        $this->actingAs($this->admin())->post('/admin/translations/sync', ['overwrite' => true]);
        $this->assertSame('Home', Translation::where(['group' => 'nav', 'key' => 'home', 'locale' => 'en'])->value('value'));
    }

    public function test_artisan_command_syncs(): void
    {
        $this->artisan('translations:sync')->assertSuccessful();

        $this->assertGreaterThan(1000, Translation::count());
        $this->assertSame(
            Translation::where('locale', 'en')->count(),
            Translation::where('locale', 'sq')->count()
        );
    }

    public function test_edit_screen_shows_all_locales_and_defaults(): void
    {
        $row = Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Home']);
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'mk', 'value' => 'Дома']);

        $this->actingAs($this->admin())->get("/admin/translations/{$row->id}/edit")
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Translations/Edit')
                ->where('translation.values.en', 'Home')
                ->where('translation.values.mk', 'Дома')
                ->where('translation.values.sr', null)
                ->where('translation.missing', ['sr', 'tr', 'sq'])
                ->has('defaults.sq')
                ->has('locales', 5)
            );
    }

    public function test_update_writes_every_locale_and_clears_empty_ones(): void
    {
        $row = Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Home']);
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'mk', 'value' => 'Дома']);

        // Warm the cache so we can prove it is invalidated
        $this->assertSame([], Translation::getAll('sr'));

        $this->actingAs($this->admin())->put("/admin/translations/{$row->id}", [
            'values' => ['en' => 'Home', 'mk' => '', 'sr' => 'Početna', 'tr' => 'Ana Sayfa', 'sq' => 'Kryefaqja'],
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/translations');

        $this->assertDatabaseMissing('translations', ['group' => 'nav', 'key' => 'home', 'locale' => 'mk']);
        $this->assertSame(['nav' => ['home' => 'Početna']], Translation::getAll('sr'));
        $this->assertSame(['nav' => ['home' => 'Kryefaqja']], Translation::getAll('sq'));
        $this->assertSame(['tr' => ['nav' => ['home' => 'Ana Sayfa']]], Translation::payloadFor('tr'));
        $this->assertSame([], Translation::getAll('xx'));

        $this->actingAs($this->admin())->put("/admin/translations/{$row->id}", [
            'values' => ['en' => ''],
        ])->assertSessionHasErrors('values.en');
    }

    public function test_store_creates_key_in_all_locales_and_rejects_duplicates(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/translations', [
            'group' => 'footer',
            'key' => 'opening_hours',
            'values' => $this->allLocales('Hours'),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(5, Translation::where(['group' => 'footer', 'key' => 'opening_hours'])->count());

        $this->actingAs($admin)->post('/admin/translations', [
            'group' => 'footer',
            'key' => 'opening_hours',
            'values' => ['en' => 'Again'],
        ])->assertSessionHasErrors('key');
    }

    public function test_index_groups_rows_per_key_and_filters_missing_locales(): void
    {
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Home']);
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'sr', 'value' => 'Početna']);
        foreach (['en', 'mk', 'sr', 'tr', 'sq'] as $locale) {
            Translation::create(['group' => 'footer', 'key' => 'contacts', 'locale' => $locale, 'value' => "Contacts {$locale}"]);
        }

        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/translations')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Translations/Index')
            ->where('translations.total', 2)
            ->where('stats.en.filled', 2)
            ->where('stats.mk.filled', 1)
            ->where('stats.mk.total', 2)
        );

        $this->actingAs($admin)->get('/admin/translations?missing=mk')->assertInertia(fn (Assert $page) => $page
            ->where('translations.total', 1)
            ->where('translations.data.0.key', 'home')
            ->where('translations.data.0.values.sr', 'Početna')
            ->where('translations.data.0.missing', ['mk', 'tr', 'sq'])
        );

        $this->actingAs($admin)->get('/admin/translations?missing=any')->assertInertia(fn (Assert $page) => $page
            ->where('translations.total', 1)
        );

        // Search matches a value in any language
        $this->actingAs($admin)->get('/admin/translations?search='.rawurlencode('Početna'))->assertInertia(fn (Assert $page) => $page
            ->where('translations.total', 1)
            ->where('translations.data.0.key', 'home')
        );

        $this->actingAs($admin)->get('/admin/translations?group=footer')->assertInertia(fn (Assert $page) => $page
            ->where('translations.total', 1)
            ->where('translations.data.0.missing', [])
        );
    }

    public function test_destroy_removes_all_locales(): void
    {
        $row = Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Home']);
        Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'tr', 'value' => 'Ana Sayfa']);

        $this->actingAs($this->admin())->delete("/admin/translations/{$row->id}")->assertRedirect('/admin/translations');

        $this->assertSame(0, Translation::where(['group' => 'nav', 'key' => 'home'])->count());
    }
}
