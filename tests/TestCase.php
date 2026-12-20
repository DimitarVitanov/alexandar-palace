<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Fail when a controller renders (or a test asserts) an Inertia page whose .vue file is missing.
        config([
            'inertia.pages.paths' => [resource_path('js/Pages')],
            'inertia.pages.ensure_pages_exist' => true,
            'inertia.testing.ensure_pages_exist' => true,
        ]);

        // Pages are rendered without a Vite manifest/dev server in tests.
        $this->withoutVite();

        // A pre-chosen locale stops SetLocale from geo-detecting the visitor's IP over the network.
        $this->withSession(['locale' => 'en', 'locale_set_by_user' => true]);
    }
}
