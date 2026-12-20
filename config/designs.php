<?php

/*
 * Public site designs. "classic" is resources/js/Pages; the others live in
 * resources/js/Designs/<Dir>/Pages and fall back to classic for pages they lack.
 *
 * DESIGN_DEFAULT picks the design every visitor gets. DESIGN_PREVIEW (staging/local
 * only) adds a switcher and lets ?design=<key> choose one per browser (cookie).
 */
return [
    'default' => env('DESIGN_DEFAULT', 'classic'),

    'preview' => (bool) env('DESIGN_PREVIEW', false),

    /*
     * `heroes`: the design's own hero photo per page component (paths under public/assets/paradise),
     * preloaded by App\Support\HeroImage in place of classic's. Pages not listed keep classic's
     * choice (and room/news/booking pages always show their record's own image).
     */
    'designs' => [
        'classic' => ['dir' => null, 'label' => 'Classic'],
        'a' => [
            'dir' => 'A',
            'label' => 'A · Editorial',
            'heroes' => [
                'Home' => 'img/library/suite-presidential-living.webp',
                'About' => 'img/about-us-modified.webp',
                'Rooms/Index' => 'img/library/bedroom-window.webp',
                'Contact' => 'img/library/hotel-twilight.webp',
                'Amenities' => 'img/library/spa-pool-lights.webp',
                'Gallery' => 'img/library/spa-pool-cascade.webp',
                'News/Index' => 'img/library/suite-presidential-study.webp',
                'Page' => 'img/library/suite-presidential-vanity.webp',
            ],
        ],
        'b' => [
            'dir' => 'B',
            'label' => 'B · Contemporary',
            'heroes' => [
                'Home' => 'img/library/hotel-twilight.webp',
                'About' => 'img/library/suite-presidential-lounge.webp',
                'Rooms/Index' => 'img/library/bedroom-lamp.webp',
                'TennisRestaurant' => 'img/activities/teniszaweb.webp',
                'Congress' => 'img/library/congress-hall.webp',
                'Celebrations' => 'img/celebrations/celebrations-banner.webp',
                'Contact' => 'img/about-us-modified.webp',
                'Amenities' => 'img/library/spa-pool-wide.webp',
                'Gallery' => 'img/library/suite-presidential-study.webp',
                'News/Index' => 'img/library/suite-presidential-office.webp',
                'Page' => 'img/library/bedroom-light.webp',
            ],
        ],
    ],
];
