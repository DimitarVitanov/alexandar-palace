<?php

namespace App\Services;

use App\Models\Translation;
use App\Support\Locales;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Imports the default UI strings (resources/js/i18n/messages.js) into the
 * `translations` table so they can be edited in Admin -> Translations.
 *
 * The JS file is exported to JSON by `node scripts/export-messages.mjs`
 * (snapshot: database/data/i18n-defaults.json). PHP never parses JS.
 */
class TranslationSync
{
    public static function defaultPath(): string
    {
        return database_path('data/i18n-defaults.json');
    }

    /**
     * Default messages from the snapshot: [locale => [group => [key => value]]],
     * limited to the configured locales.
     */
    public function defaults(?string $path = null): array
    {
        $path ??= static::defaultPath();

        if (! is_file($path)) {
            throw new RuntimeException("Translation snapshot not found at {$path}. Run `node scripts/export-messages.mjs` first.");
        }

        $json = json_decode((string) file_get_contents($path), true);

        if (! is_array($json)) {
            throw new RuntimeException("Translation snapshot at {$path} is not valid JSON.");
        }

        $messages = $json['messages'] ?? $json;

        return array_intersect_key(
            array_filter($messages, 'is_array'),
            array_flip(Locales::all())
        );
    }

    /**
     * Default value for one (group, key) in every locale (missing locales = null).
     */
    public function defaultsFor(string $group, string $key, ?array $defaults = null): array
    {
        try {
            $defaults ??= $this->defaults();
        } catch (RuntimeException) {
            $defaults = [];
        }

        $result = [];

        foreach (Locales::all() as $locale) {
            $value = $defaults[$locale][$group][$key] ?? null;
            $result[$locale] = is_string($value) ? $value : null;
        }

        return $result;
    }

    /**
     * Import defaults. Existing rows are kept unless $overwrite is true.
     *
     * @return array{created: int, updated: int, unchanged: int}
     */
    public function sync(?string $path = null, bool $overwrite = false): array
    {
        $defaults = $this->defaults($path);
        $stats = ['created' => 0, 'updated' => 0, 'unchanged' => 0];

        $existing = Translation::query()
            ->get(['id', 'group', 'key', 'locale', 'value'])
            ->keyBy(fn (Translation $t) => $t->locale.'|'.$t->group.'|'.$t->key);

        $now = now();
        $inserts = [];

        foreach ($defaults as $locale => $groups) {
            foreach ($groups as $group => $keys) {
                if (! is_array($keys)) {
                    continue;
                }

                foreach ($keys as $key => $value) {
                    if (! is_string($value)) {
                        continue;
                    }

                    $current = $existing->get($locale.'|'.$group.'|'.$key);

                    if (! $current) {
                        $inserts[] = [
                            'group' => (string) $group,
                            'key' => (string) $key,
                            'locale' => $locale,
                            'value' => $value,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $stats['created']++;

                        continue;
                    }

                    if ($overwrite && $current->value !== $value) {
                        Translation::query()->whereKey($current->id)->update(['value' => $value, 'updated_at' => $now]);
                        $stats['updated']++;

                        continue;
                    }

                    $stats['unchanged']++;
                }
            }
        }

        DB::transaction(function () use ($inserts) {
            foreach (array_chunk($inserts, 100) as $chunk) {
                Translation::query()->insert($chunk);
            }
        });

        Translation::clearCache();

        return $stats;
    }
}
