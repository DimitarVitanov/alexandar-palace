<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-locale SEO keywords for rooms and news articles
 * (meta_title / meta_description already exist on both tables).
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['rooms', 'news'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'meta_keywords')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->json('meta_keywords')->nullable()->after('meta_description');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['rooms', 'news'] as $tableName) {
            if (Schema::hasColumn($tableName, 'meta_keywords')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('meta_keywords');
                });
            }
        }
    }
};
