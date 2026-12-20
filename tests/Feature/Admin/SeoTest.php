<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Models\Setting;
use App\Services\SeoService;
use App\Support\SeoPages;
use Database\Seeders\CmsSettingsSeeder;
use Database\Seeders\SeoPagesSeeder;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

class SeoTest extends AdminTestCase
{
    private function seo(): SeoService
    {
        return app(SeoService::class);
    }

    public function test_registry_covers_every_public_page_route(): void
    {
        $expected = ['home', 'about', 'rooms', 'restaurant', 'restaurant-menu', 'tennis-restaurant', 'congress-center',
            'celebrations', 'activities', 'gallery', 'news', 'contacts', 'booking', 'amenities'];

        $this->assertEqualsCanonicalizing($expected, SeoPages::slugs());

        foreach (SeoPages::all() as $slug => $page) {
            $this->assertTrue(Route::has($page['route']), "Route for {$slug} missing");
            $this->assertSame(url($page['path']), rtrim(SeoPages::url($slug), '/') ?: url('/'));
        }
    }

    public function test_for_page_without_db_row_uses_registry_defaults(): void
    {
        app()->setLocale('en');
        $seo = $this->seo()->forPage('congress-center');

        $this->assertSame('Congress & Conference Center in Skopje', $seo['title']);
        $this->assertStringStartsWith('Conference venue in Skopje', $seo['description']);
        $this->assertSame(url('/congress-center'), $seo['canonical']);
        $this->assertFalse($seo['noindex']);
        $this->assertFalse($seo['noIndex']);
        $this->assertStringStartsWith('http', $seo['image']);
        $this->assertSame(['en', 'mk', 'sr', 'tr', 'sq'], array_keys($seo['alternateUrls']));
        $this->assertSame(url('/congress-center'), $seo['alternateUrls']['en']); // default language: plain URL
        $this->assertSame(url('/congress-center').'?locale=sr', $seo['alternateUrls']['sr']);
        $this->assertIsArray($seo['schema']);
        $this->assertSame('Alexandar Palace', $seo['site_name']);
        // The site name is NOT appended (app.js does that)
        $this->assertStringNotContainsString(' | ', $seo['title']);
        $this->assertSame(
            ['title', 'description', 'keywords', 'image', 'canonical', 'alternateUrls', 'schema', 'noindex', 'noIndex', 'site_name', 'locale'],
            array_keys($seo)
        );
    }

    public function test_for_page_uses_admin_values_per_locale_with_fallbacks(): void
    {
        Page::create([
            'slug' => 'about',
            'title' => ['en' => 'About'],
            'meta_title' => ['en' => 'About EN', 'mk' => 'За нас MK', 'sr' => ''],
            'meta_description' => ['en' => 'Desc EN'],
            'meta_keywords' => ['en' => 'kw en', 'tr' => 'kw tr'],
            'meta_image' => 'uploads/2026/12/about-share.jpg',
            'canonical_url' => '/about-us',
            'noindex' => true,
            'is_active' => true,
        ]);

        app()->setLocale('mk');
        $mk = $this->seo()->forPage('about');
        $this->assertSame('За нас MK', $mk['title']);
        $this->assertSame(SeoPages::get('about')['description']['mk'], $mk['description']); // registry Macedonian default before English
        $this->assertSame(asset('assets/paradise/uploads/2026/12/about-share.jpg'), $mk['image']);
        $this->assertSame(url('/about-us').'?locale=mk', $mk['canonical']); // each language is its own canonical
        $this->assertTrue($mk['noindex']);
        $this->assertTrue($mk['noIndex']);

        app()->setLocale('sr');
        $sr = $this->seo()->forPage('about', ['title' => 'Controller default SR']);
        // Empty sr -> controller default for the current locale wins over English
        $this->assertSame('Controller default SR', $sr['title']);

        app()->setLocale('tr');
        $tr = $this->seo()->forPage('about');
        $this->assertSame('About EN', $tr['title']);
        $this->assertSame('kw tr', $tr['keywords']);
    }

    public function test_images_are_always_absolute_and_extra_keys_are_kept(): void
    {
        Setting::create(['key' => 'og_image', 'value' => '/assets/paradise/img/hero_home_1.jpg', 'type' => 'image', 'group' => 'seo', 'label' => ['en' => 'OG']]);

        $seo = $this->seo()->forPage('gallery', ['ogType' => 'website', 'image' => 'img/gallery/1.jpg']);
        $this->assertSame(asset('assets/paradise/img/gallery/1.jpg'), $seo['image']);
        $this->assertSame('website', $seo['ogType']);

        $fallback = $this->seo()->forPage('contacts');
        $this->assertSame(url('/assets/paradise/img/hero_home_1.jpg'), $fallback['image']);

        $external = $this->seo()->forPage('contacts', ['image' => 'https://cdn.example.com/x.jpg']);
        $this->assertSame('https://cdn.example.com/x.jpg', $external['image']);
    }

    public function test_restaurant_menu_is_noindex_by_default(): void
    {
        $this->assertTrue($this->seo()->forPage('restaurant-menu')['noindex']);
    }

    public function test_home_schema_uses_real_settings_and_has_no_search_action(): void
    {
        Setting::create(['key' => 'address', 'value' => ['en' => 'Baker Street 567, Los Angeles'], 'type' => 'bilingual', 'group' => 'contact', 'label' => ['en' => 'Address']]);
        (new CmsSettingsSeeder)->run();

        $schema = $this->seo()->forPage('home')['schema'];
        $json = json_encode($schema);

        $this->assertStringNotContainsString('SearchAction', $json);
        $this->assertStringNotContainsString('search?q=', $json);
        $this->assertStringNotContainsString('Baker Street', $json);

        $hotel = collect($schema)->firstWhere('@type', 'Hotel');
        $this->assertSame('Blvd. 8th September No. 15', $hotel['address']['streetAddress']);
        $this->assertSame('+389 (2) 3092 392', $hotel['telephone']);
        $this->assertSame('info@aleksandarpalace.com.mk', $hotel['email']);
        $this->assertContains('https://www.facebook.com/hotelaleksandarpalace', $hotel['sameAs']);
        $this->assertStringStartsWith('http', $hotel['logo']);
    }

    public function test_for_room_and_for_news_use_their_seo_fields(): void
    {
        $room = Room::factory()->create([
            'slug' => 'deluxe',
            'meta_title' => ['en' => 'Deluxe SEO', 'sq' => 'Deluxe SQ'],
            'meta_keywords' => ['en' => 'deluxe'],
        ]);
        $news = News::factory()->create(['slug' => 'gala', 'meta_title' => ['en' => 'Gala SEO'], 'featured_image' => 'img/blog-1.jpg']);

        app()->setLocale('sq');
        $roomSeo = $this->seo()->forRoom($room);
        $this->assertSame('Deluxe SQ', $roomSeo['title']);
        $this->assertSame('deluxe', $roomSeo['keywords']);
        $this->assertSame(route('rooms.show', $room).'?locale=sq', $roomSeo['canonical']);

        app()->setLocale('en');
        $newsSeo = $this->seo()->forNews($news);
        $this->assertSame('Gala SEO', $newsSeo['title']);
        $this->assertSame('article', $newsSeo['ogType']);
        $this->assertSame(asset('assets/paradise/img/blog-1.jpg'), $newsSeo['image']);
    }

    public function test_admin_seo_index_lists_all_public_pages_with_completeness(): void
    {
        Page::create(['slug' => 'about', 'title' => ['en' => 'About'], 'meta_title' => ['en' => 'A', 'mk' => 'Б'], 'meta_description' => ['en' => 'D'], 'is_active' => true]);

        $this->actingAs($this->admin())->get('/admin/seo')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Seo/Index')
            ->has('pages', count(SeoPages::slugs()))
            ->where('pages', function ($pages) {
                $about = collect($pages)->firstWhere('slug', 'about');
                $amenities = collect($pages)->firstWhere('slug', 'amenities');

                return $about['locales'] === ['en' => 'complete', 'mk' => 'partial', 'sr' => 'missing', 'tr' => 'missing', 'sq' => 'missing']
                    && $about['exists'] === true
                    && $amenities['exists'] === false
                    && $amenities['edit_url'] === route('admin.seo.edit', 'amenities');
            })
        );
    }

    public function test_admin_can_edit_seo_per_locale_and_row_is_created_when_missing(): void
    {
        $this->assertDatabaseMissing('pages', ['slug' => 'amenities']);

        $this->actingAs($this->admin())->put('/admin/seo/amenities', [
            'meta_title' => $this->allLocales('Amenities'),
            'meta_description' => ['en' => 'All amenities', 'mk' => 'Сите содржини'],
            'meta_keywords' => ['en' => 'spa, pool'],
            'meta_image' => '/assets/paradise/uploads/2026/12/share.jpg',
            'canonical_url' => '',
            'noindex' => true,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $page = Page::where('slug', 'amenities')->firstOrFail();
        $this->assertSame('Amenities TR', $page->getTranslations('meta_title')['tr']);
        $this->assertSame('uploads/2026/12/share.jpg', $page->meta_image);
        $this->assertTrue($page->noindex);
        $this->assertNull($page->canonical_url);
        $this->assertSame('Amenities', $page->getTranslation('title', 'en'));

        app()->setLocale('tr');
        $this->assertSame('Amenities TR', $this->seo()->forPage('amenities')['title']);

        $this->actingAs($this->admin())->put('/admin/seo/amenities', [
            'canonical_url' => 'not a url',
        ])->assertSessionHasErrors('canonical_url');

        $this->actingAs($this->admin())->get('/admin/seo/amenities/edit')->assertInertia(fn (Assert $p) => $p
            ->component('Admin/Seo/Edit')
            ->where('page.meta_title.sq', 'Amenities SQ')
            ->where('page.noindex', true)
            ->where('defaults.meta_title.en', 'Hotel Amenities')
        );
    }

    public function test_seo_pages_seeder_creates_missing_rows_without_overwriting(): void
    {
        Page::create([
            'slug' => 'about',
            'title' => ['en' => 'About'],
            'meta_title' => ['en' => 'Owner title', 'mk' => ''],
            'meta_description' => ['en' => null, 'mk' => null],
            'is_active' => true,
        ]);

        (new SeoPagesSeeder)->run();
        (new SeoPagesSeeder)->run(); // idempotent

        $this->assertSame(count(SeoPages::slugs()), Page::whereIn('slug', SeoPages::slugs())->count());

        $about = Page::where('slug', 'about')->first();
        $this->assertSame('Owner title', $about->getTranslation('meta_title', 'en'));
        $this->assertStringStartsWith('Discover Alexandar Palace in Skopje', $about->getTranslation('meta_description', 'en'));

        $menu = Page::where('slug', 'restaurant-menu')->first();
        $this->assertTrue($menu->noindex);
        $this->assertSame('Menu of the Day', $menu->getTranslation('meta_title', 'en'));
    }

    public function test_system_pages_cannot_be_deleted_from_pages_admin(): void
    {
        $page = Page::create(['slug' => 'home', 'title' => ['en' => 'Home'], 'is_active' => true]);
        $custom = Page::create(['slug' => 'spring-offer', 'title' => ['en' => 'Spring offer'], 'is_active' => true]);

        $this->actingAs($this->admin())->delete('/admin/pages/home')->assertSessionHas('error');
        $this->assertDatabaseHas('pages', ['id' => $page->id]);

        $this->actingAs($this->admin())->delete('/admin/pages/spring-offer')->assertRedirect('/admin/pages');
        $this->assertDatabaseMissing('pages', ['id' => $custom->id]);
    }

    public function test_pages_admin_saves_seo_fields_in_all_locales(): void
    {
        Page::create(['slug' => 'about', 'title' => ['en' => 'About'], 'is_active' => true]);

        $this->actingAs($this->admin())->put('/admin/pages/about', [
            'slug' => 'ignored-on-update',
            'title' => $this->allLocales('About'),
            'content' => ['en' => 'Hello'],
            'meta_title' => ['en' => 'About SEO', 'sq' => 'Rreth nesh'],
            'meta_description' => ['en' => 'About desc'],
            'meta_keywords' => ['en' => 'about'],
            'meta_image' => 'img/about.jpg',
            'featured_image' => '/assets/paradise/img/about-us.webp',
            'canonical_url' => 'https://example.com/about',
            'noindex' => false,
            'is_active' => true,
        ])->assertSessionHasNoErrors();

        $page = Page::where('slug', 'about')->firstOrFail();
        $this->assertSame('About SQ', $page->getTranslation('title', 'sq'));
        $this->assertSame('Rreth nesh', $page->getTranslation('meta_title', 'sq'));
        $this->assertSame('img/about-us.webp', $page->featured_image);
        $this->assertSame('https://example.com/about', $page->canonical_url);
        $this->assertDatabaseMissing('pages', ['slug' => 'ignored-on-update']);
    }
}
