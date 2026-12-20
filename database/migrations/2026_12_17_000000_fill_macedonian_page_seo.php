<?php

use App\Models\Page;
use App\Support\SeoPages;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Macedonian SEO titles and descriptions for every public page (from the
 * SeoPages registry), and fuller descriptions for the pages that only had
 * one-line seeded defaults. Only empty values and untouched PageSeeder
 * defaults are replaced; anything edited in Admin → SEO is kept.
 */
return new class extends Migration
{
    private const SEEDED_DEFAULTS = [
        'meta_title' => [
            'Alexandar Palace - Luxury Hotel',
            'Александар Палас - Луксузен Хотел',
        ],
        'meta_description' => [
            'A unique luxury hotel experience.',
            'Уникатно луксузно хотелско искуство.',
            'Learn more about Alexandar Palace.',
            'Дознајте повеќе за Александар Палас.',
            'Fine dining at Alexandar Palace.',
            'Врвна гастрономија во Александар Палас.',
            'Get in touch with Alexandar Palace.',
            'Стапете во контакт со Александар Палас.',
        ],
    ];

    public function up(): void
    {
        foreach (SeoPages::all() as $slug => $definition) {
            $page = Page::query()->where('slug', $slug)->first();

            if (! $page) {
                continue;
            }

            $changes = [];

            foreach (['meta_title' => 'title', 'meta_description' => 'description'] as $column => $key) {
                $values = $page->getTranslations($column);
                $before = $values;

                foreach ($definition[$key] ?? [] as $locale => $text) {
                    $current = trim((string) ($values[$locale] ?? ''));

                    if ($current === '' || in_array($current, self::SEEDED_DEFAULTS[$column], true)) {
                        $values[$locale] = $text;
                    }
                }

                if ($values !== $before) {
                    $changes[$column] = json_encode($values, JSON_UNESCAPED_UNICODE);
                }
            }

            if ($changes) {
                DB::table('pages')->where('id', $page->id)->update($changes);
            }
        }
    }

    public function down(): void
    {
        // Data-only migration; nothing to undo.
    }
};
