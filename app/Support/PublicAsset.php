<?php

namespace App\Support;

/**
 * Image/asset path conventions used across the CMS.
 *
 * Stored paths are relative to public/assets/paradise (e.g. "img/logo.png" or
 * "uploads/2026/12/photo-ab12cd.webp"). Older rows may contain a leading
 * "/assets/paradise/..." path or a full URL; all forms are accepted.
 */
class PublicAsset
{
    public const BASE = 'assets/paradise';

    /**
     * Absolute URL for a stored path ("img/x.jpg" -> "https://host/assets/paradise/img/x.jpg").
     */
    public static function url(?string $path): ?string
    {
        $path = is_string($path) ? trim($path) : '';

        if ($path === '') {
            return null;
        }

        if (preg_match('#^(https?:)?//#i', $path)) {
            return str_starts_with($path, '//') ? 'https:'.$path : $path;
        }

        if (str_starts_with($path, '/')) {
            return url($path);
        }

        return asset(self::BASE.'/'.ltrim($path, '/'));
    }

    /**
     * Normalise user input to the stored relative form when possible.
     */
    public static function normalize(?string $path): ?string
    {
        $path = is_string($path) ? trim($path) : '';

        if ($path === '') {
            return null;
        }

        $prefix = '/'.self::BASE.'/';

        if (str_starts_with($path, $prefix)) {
            return substr($path, strlen($prefix));
        }

        return $path;
    }
}
