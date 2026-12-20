<?php

namespace App\Models;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * UI string overrides managed in Admin -> Translations.
 *
 * One row per (group, key, locale). The public app merges these over the
 * static defaults in resources/js/i18n/messages.js (database wins).
 */
class Translation extends Model
{
    protected $fillable = ['group', 'key', 'locale', 'value'];

    public const CACHE_PREFIX = 'translations_';

    public const CACHE_TTL = 3600;

    /**
     * Nested messages for one locale: ['nav' => ['home' => 'Home', ...], ...].
     * Works for every configured locale (en, mk, sr, tr, sq); unknown locales
     * return []. Empty values are skipped so the JS defaults stay in effect.
     * Cached per locale and cleared whenever a translation is saved/deleted.
     */
    public static function getAll(string $locale): array
    {
        if (! Locales::isSupported($locale)) {
            return [];
        }

        return Cache::remember(self::CACHE_PREFIX.$locale, self::CACHE_TTL, function () use ($locale) {
            $result = [];

            self::query()
                ->where('locale', $locale)
                ->orderBy('group')
                ->orderBy('key')
                ->get(['group', 'key', 'value'])
                ->each(function (Translation $translation) use (&$result) {
                    if ($translation->value === null || $translation->value === '') {
                        return;
                    }

                    $result[$translation->group][$translation->key] = $translation->value;
                });

            return $result;
        });
    }

    /**
     * Shared-prop payload for the public app: only the requested locale (plus
     * nothing else), keyed by locale so app.js can merge it directly:
     * ['sr' => ['nav' => [...], ...]].
     */
    public static function payloadFor(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        if (! Locales::isSupported($locale)) {
            $locale = Locales::fallback();
        }

        return [$locale => self::getAll($locale)];
    }

    public static function clearCache(): void
    {
        foreach (Locales::all() as $locale) {
            Cache::forget(self::CACHE_PREFIX.$locale);
        }
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }
}
