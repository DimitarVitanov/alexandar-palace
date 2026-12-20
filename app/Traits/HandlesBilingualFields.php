<?php

namespace App\Traits;

use App\Support\Locales;

/**
 * Helpers for admin controllers that edit translatable (multi-locale) fields.
 *
 * The historical name is kept for compatibility; it now handles every locale
 * configured in config/locales.php (en, mk, sr, tr, sq).
 */
trait HandlesBilingualFields
{
    /**
     * Convert model data so every translatable field is a full locale map
     * (['en' => '', 'mk' => '', 'sr' => '', 'tr' => '', 'sq' => '']).
     * Handles plain strings, JSON strings (incl. legacy double-encoded JSON) and arrays.
     */
    protected function prepareBilingualData($model, array $bilingualFields): array
    {
        $data = is_array($model) ? $model : $model->toArray();

        foreach ($bilingualFields as $field) {
            $raw = is_array($model) || ! method_exists($model, 'getTranslations')
                ? ($data[$field] ?? null)
                : $model->getTranslations($field);

            $data[$field] = Locales::normalize($raw);
        }

        return $data;
    }

    /**
     * Alias with a locale-neutral name.
     */
    protected function prepareTranslatableData($model, array $fields): array
    {
        return $this->prepareBilingualData($model, $fields);
    }

    /**
     * Validation rules for a translatable field: the fallback locale (en) can be
     * required, every other locale is optional.
     *
     * @return array<string, mixed>
     */
    protected function translatableRules(string $field, bool $required = false, ?int $max = null): array
    {
        $fallback = Locales::fallback();
        $stringRule = 'nullable|string'.($max ? "|max:{$max}" : '');

        $rules = [
            $field => ($required ? 'required' : 'nullable').'|array',
        ];

        foreach (Locales::all() as $locale) {
            $rules["{$field}.{$locale}"] = ($required && $locale === $fallback)
                ? 'required|string'.($max ? "|max:{$max}" : '')
                : $stringRule;
        }

        return $rules;
    }

    /**
     * Normalise the given translatable fields of validated input to full locale
     * maps (drops unknown keys, converts null to '').
     */
    protected function sanitizeTranslatable(array $validated, array $fields): array
    {
        foreach ($fields as $field) {
            if (array_key_exists($field, $validated)) {
                $validated[$field] = $validated[$field] === null
                    ? null
                    : Locales::sanitize($validated[$field]);
            }
        }

        return $validated;
    }
}
