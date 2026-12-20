<?php

namespace Tests\Feature\Admin;

use App\Support\Design;

class DesignPreviewTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_without_preview_everyone_gets_the_default_design(): void
    {
        config(['designs.preview' => false, 'designs.default' => 'classic']);

        $html = $this->get('/?design=a')->assertOk()->assertCookieMissing(Design::COOKIE)->getContent();

        $this->assertStringContainsString('data-design="classic"', $html);
        $this->assertSame(['current' => 'classic', 'preview' => false, 'options' => []], $this->get('/')->viewData('page')['props']['design']);
    }

    public function test_the_default_design_can_be_switched_by_config(): void
    {
        config(['designs.preview' => false, 'designs.default' => 'b']);

        $this->assertStringContainsString('data-design="b"', $this->get('/')->getContent());
    }

    public function test_an_unknown_default_falls_back_to_classic(): void
    {
        config(['designs.preview' => false, 'designs.default' => 'nope']);

        $this->assertStringContainsString('data-design="classic"', $this->get('/')->getContent());
    }

    public function test_preview_picks_the_design_from_the_query_and_remembers_it(): void
    {
        config(['designs.preview' => true]);

        $response = $this->get('/?design=a')->assertOk()->assertCookie(Design::COOKIE, 'a');
        $this->assertStringContainsString('data-design="a"', $response->getContent());

        $props = $response->viewData('page')['props']['design'];
        $this->assertSame('a', $props['current']);
        $this->assertTrue($props['preview']);
        $this->assertSame(['classic', 'a', 'b'], array_column($props['options'], 'key'));

        $this->withCookie(Design::COOKIE, 'a');
        $this->assertStringContainsString('data-design="a"', $this->get('/rooms')->getContent());
    }

    public function test_preview_ignores_unknown_designs(): void
    {
        config(['designs.preview' => true]);

        $this->get('/?design=../../etc')->assertOk()->assertCookieMissing(Design::COOKIE);
        $this->assertStringContainsString('data-design="classic"', $this->get('/?design=zzz')->getContent());
    }

    public function test_admin_pages_always_use_classic(): void
    {
        config(['designs.preview' => true]);

        $html = $this->actingAs($this->admin())->get('/admin?design=b')->assertOk()->getContent();

        $this->assertStringContainsString('data-design="classic"', $html);
    }

    public function test_pages_a_design_lacks_fall_back_to_classic(): void
    {
        app()->instance('design.current', 'b');

        $this->assertSame('resources/js/Pages/AmenitiesQR.vue', Design::pagePath('AmenitiesQR'));
    }

    public function test_each_design_preloads_its_own_hero_photo(): void
    {
        config(['designs.preview' => true, 'designs.designs.b.heroes.Home' => 'img/library/hotel-twilight.webp']);

        $this->assertStringContainsString('hero-video-poster', $this->preloadedHero('/?design=classic'));
        $this->assertStringContainsString('library/hotel-twilight', $this->preloadedHero('/?design=b'));
    }

    private function preloadedHero(string $url): string
    {
        preg_match('#<link rel="preload" as="image" fetchpriority="high" href="([^"]+)"#', $this->get($url)->getContent(), $match);

        return $match[1] ?? '';
    }
}
