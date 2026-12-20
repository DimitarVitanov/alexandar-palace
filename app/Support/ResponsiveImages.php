<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

/**
 * Resized WebP copies of site images, used for srcset/preload on large images.
 *
 * Paths are relative to public/assets/paradise (the convention used across the
 * site, e.g. "img/rooms/single/1.webp"). Variants live in
 * public/assets/paradise/responsive/<path>-<width>w.webp and are listed in
 * responsive/manifest.json. Generate them with `php artisan images:responsive`.
 */
class ResponsiveImages
{
    public const WIDTHS = [480, 768, 1200, 1600, 1920];

    private const QUALITY = 74;

    private static ?array $manifest = null;

    public static function root(): string
    {
        return public_path('assets/paradise');
    }

    public static function manifestPath(): string
    {
        return self::root().'/responsive/manifest.json';
    }

    public static function manifest(): array
    {
        if (self::$manifest === null) {
            $file = self::manifestPath();
            self::$manifest = is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
        }

        return self::$manifest;
    }

    public static function normalize(?string $path): ?string
    {
        if (! $path || preg_match('#^(https?:)?//#', $path)) {
            return null;
        }

        return ltrim(preg_replace('#^/?assets/paradise/#', '', $path), '/');
    }

    public static function url(string $path): string
    {
        return '/assets/paradise/'.ltrim($path, '/');
    }

    /**
     * src/srcset/sizes for an image; falls back to the original file when no
     * variants have been generated for it.
     */
    public static function attributes(?string $path, string $sizes = '100vw'): ?array
    {
        $path = self::normalize($path);
        if (! $path) {
            return null;
        }

        $entry = self::manifest()[$path] ?? null;
        if (! $entry) {
            return ['src' => self::url($path), 'srcset' => null, 'sizes' => null];
        }

        $srcset = collect($entry['widths'])
            ->map(fn (int $w) => self::url(self::variantPath($path, $w)).' '.$w.'w')
            ->implode(', ');
        $default = collect($entry['widths'])->first(fn (int $w) => $w >= 1200) ?? last($entry['widths']);

        return ['src' => self::url(self::variantPath($path, $default)), 'srcset' => $srcset, 'sizes' => $sizes];
    }

    public static function variantPath(string $path, int $width): string
    {
        return 'responsive/'.preg_replace('/\.[a-z0-9]+$/i', '', $path).'-'.$width.'w.webp';
    }

    /**
     * Create the WebP variants for one image (skips existing, up-to-date files).
     * Returns the widths generated, or null if the file can't be read.
     */
    public static function generate(string $path, bool $force = false): ?array
    {
        $path = self::normalize($path);
        $source = $path ? self::root().'/'.$path : null;
        if (! $source || ! is_file($source)) {
            return null;
        }

        $image = match (strtolower(pathinfo($source, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($source),
            'png' => @imagecreatefrompng($source),
            'webp' => @imagecreatefromwebp($source),
            'avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($source) : false,
            default => false,
        };
        if (! $image) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $widths = array_values(array_filter(self::WIDTHS, fn ($w) => $w < $width));
        $widths[] = min($width, max(self::WIDTHS));
        $widths = array_values(array_unique($widths));

        foreach ($widths as $w) {
            $target = self::root().'/'.self::variantPath($path, $w);
            if (! $force && is_file($target) && filemtime($target) >= filemtime($source)) {
                continue;
            }
            File::ensureDirectoryExists(dirname($target));
            $h = (int) round($height * $w / $width);
            $resized = imagecreatetruecolor($w, $h);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $w, $h, $width, $height);
            imagewebp($resized, $target, self::QUALITY);
            imagedestroy($resized);
        }
        imagedestroy($image);

        $manifest = self::manifest();
        $manifest[$path] = ['w' => $width, 'h' => $height, 'widths' => $widths];
        ksort($manifest);
        File::ensureDirectoryExists(dirname(self::manifestPath()));
        file_put_contents(self::manifestPath(), json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");
        self::$manifest = $manifest;

        return $widths;
    }
}
