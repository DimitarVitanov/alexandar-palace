<?php

namespace Tests\Feature\Admin;

use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\Translation;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;

class AdminPagesRenderTest extends AdminTestCase
{
    /**
     * Every CMS GET route owned by the content/SEO/settings modules.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function staticRoutes(): array
    {
        return [
            'dashboard' => ['/admin', 'Admin/Dashboard'],
            'homepage' => ['/admin/homepage', 'Admin/Homepage/Index'],
            'pages index' => ['/admin/pages', 'Admin/Pages/Index'],
            'pages create' => ['/admin/pages/create', 'Admin/Pages/Form'],
            'rooms index' => ['/admin/rooms', 'Admin/Rooms/Index'],
            'rooms create' => ['/admin/rooms/create', 'Admin/Rooms/Form'],
            'news index' => ['/admin/news', 'Admin/News/Index'],
            'news create' => ['/admin/news/create', 'Admin/News/Form'],
            'gallery index' => ['/admin/gallery', 'Admin/Gallery/Index'],
            'gallery create' => ['/admin/gallery/create', 'Admin/Gallery/Form'],
            'testimonials index' => ['/admin/testimonials', 'Admin/Testimonials/Index'],
            'testimonials create' => ['/admin/testimonials/create', 'Admin/Testimonials/Form'],
            'users index' => ['/admin/users', 'Admin/Users/Index'],
            'users create' => ['/admin/users/create', 'Admin/Users/Form'],
            'settings' => ['/admin/settings', 'Admin/Settings/Index'],
            'translations index' => ['/admin/translations', 'Admin/Translations/Index'],
            'translations create' => ['/admin/translations/create', 'Admin/Translations/Create'],
            'seo index' => ['/admin/seo', 'Admin/Seo/Index'],
            'seo edit (no row yet)' => ['/admin/seo/amenities/edit', 'Admin/Seo/Edit'],
            'menu' => ['/admin/menu', 'Admin/Menu/Index'],
        ];
    }

    #[DataProvider('staticRoutes')]
    public function test_admin_can_open_page(string $uri, string $component): void
    {
        $this->actingAs($this->admin())
            ->get($uri)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component));
    }

    #[DataProvider('staticRoutes')]
    public function test_guest_is_redirected_to_login(string $uri): void
    {
        $this->get($uri)->assertRedirect('/login');
    }

    #[DataProvider('staticRoutes')]
    public function test_non_admin_is_redirected_home(string $uri): void
    {
        $this->actingAs($this->nonAdmin())->get($uri)->assertRedirect('/');
    }

    public function test_edit_pages_render_for_existing_records(): void
    {
        $admin = $this->admin();

        $page = Page::create(['slug' => 'about', 'title' => ['en' => 'About', 'mk' => 'За нас'], 'is_active' => true]);
        $room = Room::factory()->create();
        $news = News::factory()->create(['slug' => 'hello-world']);
        $gallery = GalleryItem::create(['image' => 'img/gallery/1.jpg', 'title' => ['en' => 'Lobby'], 'is_active' => true]);
        $testimonial = Testimonial::create(['name' => 'Ana', 'comment' => 'Great', 'rating' => 5, 'date' => '2026-05-01']);
        $translation = Translation::create(['group' => 'nav', 'key' => 'home', 'locale' => 'en', 'value' => 'Home']);

        $cases = [
            "/admin/pages/{$page->slug}/edit" => 'Admin/Pages/Form',
            "/admin/rooms/{$room->slug}/edit" => 'Admin/Rooms/Form',
            "/admin/news/{$news->id}/edit" => 'Admin/News/Form',
            "/admin/gallery/{$gallery->id}/edit" => 'Admin/Gallery/Form',
            "/admin/testimonials/{$testimonial->id}/edit" => 'Admin/Testimonials/Form',
            "/admin/users/{$admin->id}/edit" => 'Admin/Users/Form',
            "/admin/translations/{$translation->id}/edit" => 'Admin/Translations/Edit',
            '/admin/seo/about/edit' => 'Admin/Seo/Edit',
        ];

        foreach ($cases as $uri => $component) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertOk()
                ->assertInertia(fn (Assert $inertia) => $inertia->component($component));
        }
    }

    public function test_unknown_seo_slug_is_404(): void
    {
        $this->actingAs($this->admin())->get('/admin/seo/does-not-exist/edit')->assertNotFound();
    }

    public function test_admin_menu_links_all_resolve_to_registered_routes(): void
    {
        $layout = file_get_contents(resource_path('js/Pages/Admin/Layout.vue'));
        preg_match_all("/route: '([a-z0-9.\-]+)'/", $layout, $matches);

        $this->assertNotEmpty($matches[1]);

        // Items guarded by route existence may legitimately be missing; everything else must exist.
        $optional = ['admin.court-settings.index'];

        foreach ($matches[1] as $name) {
            if (in_array($name, $optional, true)) {
                continue;
            }

            $this->assertTrue(Route::has($name), "Menu route [{$name}] is not registered.");
        }

        $this->assertContains('admin.room-units.index', $matches[1], 'Room units must be reachable from the menu.');
        $this->assertContains('admin.seo.index', $matches[1]);
    }
}
