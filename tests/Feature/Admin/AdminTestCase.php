<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Shared setup for the CMS/admin tests: in-memory DB, faked mail, a fixed
 * session locale (so SetLocale never does an IP lookup) and Inertia's
 * "page component must exist" check (config/inertia.php -> testing.ensure_pages_exist).
 */
abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        config(['inertia.testing.ensure_pages_exist' => true]);
        $this->withSession(['locale' => 'en', 'locale_set_by_user' => true]);
    }

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    protected function nonAdmin(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    protected function useLocale(string $locale): static
    {
        app()->setLocale($locale);

        return $this->withSession(['locale' => $locale, 'locale_set_by_user' => true]);
    }

    /**
     * ['en' => $en, 'mk' => ..., 'sr' => ..., 'tr' => ..., 'sq' => ...]
     */
    protected function allLocales(string $prefix): array
    {
        return [
            'en' => "{$prefix} EN",
            'mk' => "{$prefix} MK",
            'sr' => "{$prefix} SR",
            'tr' => "{$prefix} TR",
            'sq' => "{$prefix} SQ",
        ];
    }
}
