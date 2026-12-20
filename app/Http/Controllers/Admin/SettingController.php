<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SiteSettings;
use App\Support\Locales;
use App\Support\PublicAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        $definitions = SiteSettings::definitions();
        $stored = Setting::query()->orderBy('id')->get()->keyBy('key');
        $order = array_flip(array_keys($definitions));
        $groupMeta = SiteSettings::groups();

        $items = collect();

        foreach ($stored as $key => $setting) {
            $items->push($this->present($key, $setting, $definitions[$key] ?? null));
        }

        // Known settings that are not in the database yet (seeder not run) are
        // shown with their default value so they can be saved right away.
        foreach ($definitions as $key => $definition) {
            if (! $stored->has($key)) {
                $items->push($this->present($key, null, $definition));
            }
        }

        $groups = $items
            ->sortBy(fn (array $item) => $order[$item['key']] ?? PHP_INT_MAX)
            ->groupBy('group')
            ->map(fn ($settings, $group) => [
                'key' => $group,
                'label' => $groupMeta[$group]['label'] ?? ucfirst($group),
                'icon' => $groupMeta[$group]['icon'] ?? 'bi-folder',
                'description' => $groupMeta[$group]['description'] ?? '',
                'settings' => $settings->values()->all(),
            ])
            ->sortBy(fn (array $group) => array_search($group['key'], array_keys($groupMeta), true) === false
                ? PHP_INT_MAX
                : array_search($group['key'], array_keys($groupMeta), true))
            ->values()
            ->all();

        return Inertia::render('Admin/Settings/Index', [
            'groups' => $groups,
            'locales' => Locales::options(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $definitions = SiteSettings::definitions();
        $stored = Setting::query()->get()->keyBy('key');
        $input = $request->input('settings', []);

        if (! is_array($input)) {
            $input = [];
        }

        // Only known (defined or existing) keys are accepted.
        $keys = array_values(array_filter(
            array_keys($input),
            fn ($key) => is_string($key) && (isset($definitions[$key]) || $stored->has($key))
        ));

        $rules = [];

        foreach ($keys as $key) {
            $type = $this->typeFor($key, $stored->get($key), $definitions[$key] ?? null);
            $rules = array_merge($rules, $this->rulesFor("settings.{$key}", $type, $definitions[$key] ?? []));
        }

        $request->validate($rules, [], collect($keys)->mapWithKeys(fn ($key) => [
            "settings.{$key}" => $definitions[$key]['label'] ?? $key,
        ])->all());

        foreach ($keys as $key) {
            $definition = $definitions[$key] ?? null;
            $setting = $stored->get($key) ?? new Setting(['key' => $key]);
            $type = $this->typeFor($key, $stored->get($key), $definition);

            if (! $setting->exists) {
                $setting->type = $definition['type'] ?? 'text';
                $setting->group = $definition['group'] ?? 'general';
                $setting->label = ['en' => $definition['label'] ?? $key];
                $setting->description = $definition['description'] ?? null;
            }

            $setting->value = $this->castValue($input[$key] ?? null, $type);
            $setting->save();
        }

        SiteSettings::clearCache();

        return back()->with('success', __('Settings updated successfully.'));
    }

    private function present(string $key, ?Setting $setting, ?array $definition): array
    {
        $type = $this->typeFor($key, $setting, $definition);
        $raw = $setting ? $setting->value : ($definition['default'] ?? null);

        $label = $definition['label']
            ?? ($setting ? ($setting->getTranslations('label')['en'] ?: null) : null)
            ?? str_replace('_', ' ', ucfirst($key));

        return [
            'key' => $key,
            'group' => $definition['group'] ?? $setting?->group ?? 'general',
            'type' => $type,
            'label' => $label,
            'description' => $definition['description'] ?? $setting?->description,
            'options' => $definition['options'] ?? null,
            'value' => $this->presentValue($raw, $type),
            'preview_url' => $type === 'image' ? PublicAsset::url(is_string($raw) ? $raw : null) : null,
            'stored' => (bool) $setting,
        ];
    }

    /**
     * Effective editor type. Legacy "bilingual" and any text setting that
     * actually holds a locale map (e.g. default_meta_description, which used to
     * render "[object Object]") are edited as translatable.
     */
    private function typeFor(string $key, ?Setting $setting, ?array $definition): string
    {
        $type = $definition['type'] ?? $setting?->type ?? 'text';

        if ($type === 'bilingual') {
            return 'translatable';
        }

        if (! SiteSettings::isTranslatableType($type) && $setting && is_array($setting->value) && Locales::isMap($setting->value)) {
            return $type === 'textarea' ? 'translatable_textarea' : 'translatable';
        }

        return $type;
    }

    private function presentValue(mixed $value, string $type): mixed
    {
        if (SiteSettings::isTranslatableType($type)) {
            return Locales::normalize($value);
        }

        if ($type === 'boolean') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if (is_array($value)) {
            return (string) (Locales::resolve($value, Locales::fallback()) ?? '');
        }

        return $value === null ? '' : (string) $value;
    }

    private function castValue(mixed $value, string $type): mixed
    {
        if (SiteSettings::isTranslatableType($type)) {
            return array_map(fn ($item) => trim((string) $item), Locales::sanitize($value));
        }

        if ($type === 'boolean') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if ($type === 'image') {
            return (string) (PublicAsset::normalize(is_string($value) ? $value : null) ?? '');
        }

        if (is_array($value)) {
            return (string) (Arr::first($value) ?? '');
        }

        return $value === null ? '' : trim((string) $value);
    }

    private function rulesFor(string $field, string $type, array $definition): array
    {
        if (SiteSettings::isTranslatableType($type)) {
            $rules = [$field => ['nullable', 'array']];

            foreach (Locales::all() as $locale) {
                $rules["{$field}.{$locale}"] = ['nullable', 'string', 'max:5000'];
            }

            return $rules;
        }

        return [$field => match ($type) {
            'email' => ['nullable', 'email', 'max:255'],
            'url' => ['nullable', 'url:http,https', 'max:2048'],
            'boolean' => ['nullable', 'boolean'],
            'number' => ['nullable', 'numeric'],
            'time' => ['nullable', 'string', 'max:20'],
            'select' => ['nullable', 'in:'.implode(',', array_map('strval', array_keys($definition['options'] ?? [])))],
            'image' => ['nullable', 'string', 'max:2048'],
            'textarea' => ['nullable', 'string', 'max:10000'],
            default => ['nullable', 'string', 'max:2048'],
        }];
    }
}
