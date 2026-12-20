<?php

namespace Tests\Feature\Admin;

class SeoHeadTest extends AdminTestCase
{
    public function test_seo_tags_are_in_the_html_for_crawlers_without_javascript(): void
    {
        $html = $this->withHeader('User-Agent', 'Googlebot')->get('/congress-center')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="en"', $html);
        $this->assertMatchesRegularExpression('#<title>Congress &amp; Conference Center in Skopje - [^<]+</title>#', $html);
        $this->assertStringContainsString('<meta data-inertia="ssr" name="description" content="Conference venue in Skopje', $html);
        $this->assertStringContainsString('<link data-inertia="ssr" rel="canonical" href="'.url('/congress-center').'">', $html);
        $this->assertStringContainsString('<link data-inertia="ssr" rel="alternate" hreflang="mk" href="'.url('/congress-center').'?locale=mk">', $html);
        $this->assertStringContainsString('<link data-inertia="ssr" rel="alternate" hreflang="x-default" href="'.url('/congress-center').'">', $html);
        $this->assertStringContainsString('<script data-inertia="ssr" type="application/ld+json">', $html);
    }

    public function test_the_macedonian_version_is_its_own_canonical(): void
    {
        $html = $this->get('/congress-center?locale=mk')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="mk"', $html);
        $this->assertStringContainsString('<link data-inertia="ssr" rel="canonical" href="'.url('/congress-center').'?locale=mk">', $html);
        $this->assertStringContainsString('<meta data-inertia="ssr" property="og:locale" content="mk_MK">', $html);
        $this->assertStringContainsString('<meta data-inertia="ssr" property="og:locale:alternate" content="en_US">', $html);
    }

    public function test_admin_pages_get_no_public_seo_tags(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin')->getContent();

        $this->assertStringNotContainsString('data-inertia="ssr"', $html);
    }
}
