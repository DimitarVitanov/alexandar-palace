<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Which public design (config/designs.php) the current request renders.
 */
class Design
{
    public const COOKIE = 'design';

    public static function current(): string
    {
        return app()->bound('design.current') ? app('design.current') : self::default();
    }

    public static function default(): string
    {
        $default = config('designs.default', 'classic');

        return self::exists($default) ? $default : 'classic';
    }

    public static function exists(?string $key): bool
    {
        return is_string($key) && array_key_exists($key, config('designs.designs', []));
    }

    public static function preview(): bool
    {
        return (bool) config('designs.preview');
    }

    /** Chosen design: ?design= (preview only), then the preview cookie, then the default. */
    public static function resolve(Request $request): string
    {
        if (self::preview()) {
            foreach ([$request->query('design'), $request->cookie(self::COOKIE)] as $candidate) {
                if (self::exists($candidate)) {
                    return $candidate;
                }
            }
        }

        return self::default();
    }

    /** Directory under resources/js/Designs, or null for classic. */
    public static function dir(?string $key = null): ?string
    {
        return config('designs.designs.'.($key ?? self::current()).'.dir');
    }

    /** Source path of a page component for the current design (classic when the design lacks it). */
    public static function pagePath(string $component): string
    {
        $dir = self::dir();
        if ($dir && is_file(resource_path("js/Designs/{$dir}/Pages/{$component}.vue"))) {
            return "resources/js/Designs/{$dir}/Pages/{$component}.vue";
        }

        return "resources/js/Pages/{$component}.vue";
    }

    /** Shared with the client (HandleInertiaRequests). */
    public static function payload(): array
    {
        return [
            'current' => self::current(),
            'preview' => self::preview(),
            'options' => self::preview()
                ? collect(config('designs.designs'))->map(fn ($d, $key) => ['key' => $key, 'label' => $d['label']])->values()->all()
                : [],
        ];
    }
}
