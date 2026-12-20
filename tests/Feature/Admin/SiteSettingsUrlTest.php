<?php

namespace Tests\Feature\Admin;

use App\Services\SiteSettings;
use Illuminate\Support\Facades\URL;

class SiteSettingsUrlTest extends AdminTestCase
{
    public function test_cached_settings_build_logo_urls_for_the_current_host(): void
    {
        // A console command (no request) fills the cache first...
        URL::forceRootUrl('http://localhost');
        $this->assertStringStartsWith('http://localhost/', app(SiteSettings::class)->publicPayload('en')['logo']);

        // ...the site still gets its own host from the cached payload
        URL::forceRootUrl('https://hotel.example');
        $payload = app(SiteSettings::class)->publicPayload('en');

        $this->assertStringEndsWith('://hotel.example/assets/paradise/img/logo.png', $payload['logo']);
        $this->assertStringContainsString('://hotel.example/', $payload['default_og_image']);
    }
}
