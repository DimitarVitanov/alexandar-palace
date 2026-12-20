<?php

use Database\Seeders\CmsDefaultsSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Applies the CMS defaults on deploy (`php artisan migrate`), so the public site
 * never shows the template's demo contact data: real contact settings, a pages
 * row + SEO for every public page, and default UI translations for all five
 * languages. Idempotent; never overwrites values edited in the admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Tests start from an empty database (the seeder has its own tests)
        if (app()->environment('testing')) {
            return;
        }

        (new CmsDefaultsSeeder)->run();
    }

    public function down(): void
    {
        // Data-only migration; nothing to undo.
    }
};
