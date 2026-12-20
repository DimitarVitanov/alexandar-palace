<?php

return [
    'default_description' => 'Luxury hotel experience in the heart of the city. Book your stay at Alexandar Palace today.',
    // Absolute so it can be used directly in og:image (falls back to a relative path without APP_URL).
    // The admin-editable value lives in Settings -> SEO defaults (og_image); prefer
    // SiteSettings::publicPayload()['default_og_image'] / SeoService.
    'default_image' => rtrim((string) env('APP_URL', ''), '/').'/assets/paradise/img/hero_home_1.jpg',
    'locale' => 'en',
    'alternate_locales' => ['en', 'mk', 'sr', 'tr', 'sq'],
];
