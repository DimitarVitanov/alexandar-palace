<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\SeoPages;
use Illuminate\Database\Seeder;

/**
 * Idempotent: makes sure every public page listed in App\Support\SeoPages has a
 * `pages` row (so its SEO can be edited in Admin -> SEO) and fills EMPTY meta
 * fields with the defaults that were hard-coded in the public controllers.
 * Existing (owner-edited) values are never overwritten.
 */
class SeoPagesSeeder extends Seeder
{
    private const FIELDS = [
        'meta_title' => 'title',
        'meta_description' => 'description',
        'meta_keywords' => 'keywords',
    ];

    public function run(): void
    {
        $sort = (int) Page::query()->max('sort_order');

        foreach (SeoPages::all() as $slug => $definition) {
            $page = Page::query()->where('slug', $slug)->first();

            if (! $page) {
                Page::create([
                    'slug' => $slug,
                    'title' => $definition['name'],
                    'meta_title' => $definition['title'],
                    'meta_description' => $definition['description'],
                    'meta_keywords' => $definition['keywords'],
                    'noindex' => $definition['noindex'],
                    'is_active' => true,
                    'sort_order' => ++$sort,
                ]);

                continue;
            }

            $dirty = false;

            foreach (self::FIELDS as $column => $key) {
                $current = $page->getTranslations($column);
                $merged = $current;

                foreach ($definition[$key] as $locale => $value) {
                    if (array_key_exists($locale, $merged) && trim($merged[$locale]) === '') {
                        $merged[$locale] = $value;
                    }
                }

                if ($merged !== $current) {
                    $page->{$column} = array_filter($merged, fn ($v) => $v !== '');
                    $dirty = true;
                }
            }

            if ($dirty) {
                $page->save();
            }
        }
    }
}
