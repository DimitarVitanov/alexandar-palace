<?php

namespace Database\Seeders;

use App\Services\TranslationSync;
use Illuminate\Database\Seeder;

/**
 * One-shot, idempotent CMS defaults:
 *   php artisan db:seed --class=CmsDefaultsSeeder
 *
 * 1. Site settings (real contact data, hours, branding; replaces demo values)
 * 2. A `pages` row + default SEO for every public page
 * 3. Default UI translations for all 5 locales (missing rows only)
 */
class CmsDefaultsSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CmsSettingsSeeder::class,
            SeoPagesSeeder::class,
        ]);

        $stats = app(TranslationSync::class)->sync();

        $this->command?->info("Translations: {$stats['created']} created, {$stats['unchanged']} already present.");
    }
}
