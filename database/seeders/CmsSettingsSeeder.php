<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\SiteSettings;
use App\Support\Locales;
use Illuminate\Database\Seeder;

/**
 * Idempotent: creates the missing site settings (contact, hours, branding...)
 * with the real values that were hard-coded in the public Vue files, fixes
 * the metadata (type / group / label) of existing settings, and replaces the
 * known demo values ("Baker Street 567, Los Angeles", "+389 2 123 4567", ...).
 * Values edited by the owner are never overwritten.
 */
class CmsSettingsSeeder extends Seeder
{
    /**
     * Demo values shipped by the original SettingSeeder => replaced by the real default.
     */
    private const DEMO_VALUES = [
        'phone' => ['+389 2 123 4567'],
        'email' => ['info@alexandarpalace.com'],
        'facebook_url' => ['https://facebook.com/alexandarpalace', '#0'],
        'instagram_url' => ['https://instagram.com/alexandarpalace', '#0'],
        'twitter_url' => ['https://twitter.com/alexandarpalace', '#0'],
        'whatsapp' => ['+38970123456'],
        'latitude' => ['41.9981'],
        'longitude' => ['21.4254'],
        'logo' => ['img/logo.svg'],
    ];

    /**
     * Legacy duplicate keys with placeholder values ("#0") - removed when unused.
     */
    private const LEGACY_KEYS = ['facebook', 'instagram', 'twitter'];

    public function run(): void
    {
        $position = 0;

        foreach (SiteSettings::definitions() as $key => $definition) {
            $position++;
            $setting = Setting::query()->where('key', $key)->first();

            if (! $setting) {
                Setting::create([
                    'key' => $key,
                    'value' => $this->normalizeValue($definition['default'], $definition['type']),
                    'type' => $definition['type'],
                    'group' => $definition['group'],
                    'label' => ['en' => $definition['label']],
                    'description' => $definition['description'] ?? null,
                ]);

                continue;
            }

            $setting->type = $definition['type'];
            $setting->group = $definition['group'];
            $setting->label = array_filter(
                ['en' => $definition['label']] + $setting->getTranslations('label'),
                fn ($value) => $value !== ''
            );

            if (! empty($definition['description']) && blank($setting->description)) {
                $setting->description = $definition['description'];
            }

            $value = $setting->value;

            if ($value === null || $this->isDemoValue($key, $value)) {
                $value = $definition['default'];
            }

            $setting->value = $this->normalizeValue($value, $definition['type']);
            $setting->save();
        }

        Setting::query()
            ->whereIn('key', self::LEGACY_KEYS)
            ->get()
            ->filter(fn (Setting $setting) => in_array($setting->value, ['#0', '', null], true))
            ->each->delete();

        SiteSettings::clearCache();
    }

    private function isDemoValue(string $key, mixed $value): bool
    {
        if ($key === 'address') {
            return str_contains((string) json_encode($value), 'Baker Street');
        }

        return in_array($value, self::DEMO_VALUES[$key] ?? [], true);
    }

    private function normalizeValue(mixed $value, string $type): mixed
    {
        if (SiteSettings::isTranslatableType($type)) {
            $map = Locales::normalize($value);

            return array_filter($map, fn ($item) => $item !== '') ?: ['en' => ''];
        }

        if ($type === 'boolean') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if (is_array($value)) {
            return Locales::resolve($value, Locales::fallback());
        }

        return $value === null ? '' : (string) $value;
    }
}
