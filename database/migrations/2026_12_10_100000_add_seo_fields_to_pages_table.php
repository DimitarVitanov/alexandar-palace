<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEO admin: per-page robots + canonical override.
 * (meta_title / meta_description / meta_keywords / meta_image already exist.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'noindex')) {
                $table->boolean('noindex')->default(false)->after('meta_image');
            }

            if (! Schema::hasColumn('pages', 'canonical_url')) {
                $table->string('canonical_url')->nullable()->after('meta_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (Schema::hasColumn('pages', 'noindex')) {
                $table->dropColumn('noindex');
            }

            if (Schema::hasColumn('pages', 'canonical_url')) {
                $table->dropColumn('canonical_url');
            }
        });
    }
};
