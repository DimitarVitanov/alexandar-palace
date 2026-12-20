<?php

namespace App\Support;

/**
 * Single source of truth for the content locales (config/locales.php).
 *
 * Translatable values are stored as JSON maps: {"en": "...", "mk": "...", ...}.
 * Maps are additive: a value may contain only some locales; missing or empty
 * locales fall back to the fallback locale (en).
 */
class Locales
{
    /**
     * @return array<int, string> e.g. ['en', 'mk', 'sr', 'tr', 'sq']
     */
    public static function all(): array
    {
        return array_keys(config('locales.supported', ['en' => []]));
    }

    /**
     * @return array<string, array{label: string, native: string, og: string}>
     */
    public static function definitions(): array
    {
        return config('locales.supported', []);
    }

    /**
     * Front-end friendly list: [['code' => 'en', 'label' => 'English', 'native' => 'English'], ...]
     */
    public static function options(): array
    {
        return collect(static::definitions())
            ->map(fn (array $def, string $code) => ['code' => $code] + $def)
            ->values()
            ->all();
    }

    public static function fallback(): string
    {
        return config('locales.fallback', 'en');
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && in_array($locale, static::all(), true);
    }

    /**
     * ['en' => '', 'mk' => '', ...]
     */
    public static function emptyMap(): array
    {
        return array_fill_keys(static::all(), '');
    }

    /**
     * Is the array a translation map, i.e. only locale keys with string/null values?
     */
    public static function isMap(mixed $value): bool
    {
        if (! is_array($value) || $value === []) {
            return false;
        }

        $locales = static::all();

        foreach ($value as $key => $item) {
            if (! is_string($key) || ! in_array(strtolower($key), $locales, true)) {
                return false;
            }

            if (! is_string($item) && ! is_null($item)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Turn anything (array map, JSON string, double-encoded JSON string, plain
     * string, null) into a full map containing every configured locale.
     * Plain strings are treated as the fallback-locale (en) value.
     */
    public static function normalize(mixed $value): array
    {
        $map = static::emptyMap();

        $value = static::decode($value);

        if (is_array($value)) {
            foreach ($map as $locale => $_) {
                $item = $value[$locale] ?? null;
                $map[$locale] = is_scalar($item) ? (string) $item : '';
            }

            return $map;
        }

        if (is_scalar($value) && $value !== '') {
            $map[static::fallback()] = (string) $value;
        }

        return $map;
    }

    /**
     * Keep only the configured locale keys with string values (for saving).
     * Unknown keys are dropped; null becomes ''.
     */
    public static function sanitize(mixed $value): array
    {
        return static::normalize($value);
    }

    /**
     * Resolve a map for a locale. Empty strings count as missing, so an empty
     * "sr" falls back to "en". When no locale has content, the raw value of the
     * requested locale (usually '' or null) is returned.
     */
    public static function resolve(mixed $value, ?string $locale = null): mixed
    {
        $value = static::decode($value);

        if (! is_array($value)) {
            return $value;
        }

        $locale ??= app()->getLocale();
        $fallback = static::fallback();

        foreach (array_unique([$locale, $fallback, ...array_keys($value)]) as $candidate) {
            $item = $value[$candidate] ?? null;

            if (is_string($item) && trim($item) !== '') {
                return $item;
            }

            if ($item !== null && ! is_string($item)) {
                // Non-string payloads (nested arrays etc.) are returned untouched.
                return $item;
            }
        }

        return $value[$locale] ?? $value[$fallback] ?? null;
    }

    /**
     * Locales that have a non-empty value in the map.
     *
     * @return array<int, string>
     */
    public static function filled(mixed $value): array
    {
        $map = static::normalize($value);

        return array_values(array_filter(
            array_keys($map),
            fn (string $locale) => trim($map[$locale]) !== ''
        ));
    }

    /**
     * Locales that have no value in the map.
     *
     * @return array<int, string>
     */
    public static function missing(mixed $value): array
    {
        return array_values(array_diff(static::all(), static::filled($value)));
    }

    /**
     * Decode JSON (including the legacy double-encoded form "\"{...}\"").
     */
    public static function decode(mixed $value): mixed
    {
        for ($i = 0; $i < 2 && is_string($value); $i++) {
            $trimmed = ltrim($value);

            if ($trimmed === '' || ! in_array($trimmed[0], ['{', '"', '['], true)) {
                break;
            }

            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }

            $value = $decoded;
        }

        return $value;
    }
}
