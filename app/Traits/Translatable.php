<?php

namespace App\Traits;

use App\Support\Locales;

/**
 * Translatable JSON attributes ({"en": "...", "mk": "...", "sr": ..., "tr": ..., "sq": ...}).
 *
 * - Reading `$model->title` returns the value for the current locale, falling
 *   back to the fallback locale (en) when the current locale is missing/empty.
 * - `$model->getTranslations('title')` returns the full map with every
 *   configured locale (config/locales.php) - use this in admin forms.
 * - Locales are additive: older rows that only contain en/mk keep working.
 */
trait Translatable
{
    public function getTranslation(string $attribute, ?string $locale = null): mixed
    {
        $locale = $locale ?? app()->getLocale();

        return Locales::resolve($this->getAttributeValue($attribute), $locale);
    }

    /**
     * Full translation map for an attribute: ['en' => '...', 'mk' => '...', ...].
     */
    public function getTranslations(string $attribute): array
    {
        return Locales::normalize($this->getAttributeValue($attribute));
    }

    public function getAttribute($key)
    {
        if (in_array($key, $this->translatable ?? [])) {
            return $this->getTranslation($key);
        }

        return parent::getAttribute($key);
    }

    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->translatable ?? []) && is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return parent::setAttribute($key, $value);
    }

    public function toArray()
    {
        $array = parent::toArray();

        if (! $this->shouldLocalizeArray()) {
            return $array;
        }

        foreach ($array as $key => $value) {
            $array[$key] = $this->localizeArrayValue($value);
        }

        return $array;
    }

    protected function shouldLocalizeArray(): bool
    {
        if (! function_exists('request')) {
            return true;
        }

        $request = request();

        if (! $request) {
            return true;
        }

        // Admin edit forms need the raw translation arrays to populate inputs.
        // Check for any admin route that needs raw arrays
        return ! ($request->routeIs('admin.*.edit') ||
                  $request->routeIs('admin.homepage.*') ||
                  $request->routeIs('admin.menu.*'));
    }

    protected function localizeArrayValue(mixed $value): mixed
    {
        if (is_string($value)) {
            $decoded = Locales::decode($value);

            if (is_array($decoded) && $this->isTranslationMap($decoded)) {
                return $this->resolveTranslationMap($decoded);
            }

            return $value;
        }

        if (is_array($value)) {
            if ($this->isTranslationMap($value)) {
                return $this->resolveTranslationMap($value);
            }

            return array_map(fn ($item) => $this->localizeArrayValue($item), $value);
        }

        return $value;
    }

    protected function isTranslationMap(array $value): bool
    {
        return Locales::isMap($value);
    }

    protected function resolveTranslationMap(array $value): ?string
    {
        return Locales::resolve($value, app()->getLocale());
    }
}
