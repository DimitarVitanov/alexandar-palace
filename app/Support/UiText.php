<?php

namespace App\Support;

use App\Models\Translation;
use App\Services\TranslationSync;
use RuntimeException;

/**
 * Server-side lookup of the public UI texts (`t('congress.intro_text')` in Vue):
 * the defaults from resources/js/i18n/messages.js (JSON snapshot) with the
 * texts edited in Admin -> Translations on top, exactly like app.js merges them.
 *
 * Usage: UiText::get('congress.hero_title', 'mk');   // falls back to English
 */
class UiText
{
    /** @var array<string, array<string, array<string, string>>>|null */
    private static ?array $defaults = null;

    public static function get(string $key, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        [$group, $item] = array_pad(explode('.', $key, 2), 2, '');

        foreach (array_unique([$locale, Locales::fallback()]) as $candidate) {
            $value = Translation::getAll($candidate)[$group][$item]
                ?? self::defaults()[$candidate][$group][$item]
                ?? null;

            if (is_string($value) && trim($value) !== '') {
                return $value;
            }
        }

        return null;
    }

    private static function defaults(): array
    {
        if (self::$defaults === null) {
            try {
                self::$defaults = app(TranslationSync::class)->defaults();
            } catch (RuntimeException) {
                self::$defaults = [];
            }
        }

        return self::$defaults;
    }
}
