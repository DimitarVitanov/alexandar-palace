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
            'label' => 'A · Grand Luxury',
            'heroes' => [
                'Home' => 'img/library/hotel-twilight.webp',
                'About' => 'img/about-us-modified.webp',
                'Rooms/Index' => 'img/library/suite-presidential-living.webp',
                'Contact' => 'img/about-us-modified.webp',
                'Amenities' => 'img/library/spa-pool-lights.webp',
                'Restaurant' => 'img/library/terrace-cocktail.webp',
                'MenuOfTheDay' => 'img/library/terrace-cocktail.webp',
                'TennisRestaurant' => 'img/activities/teniszaweb.webp',
                'Congress' => 'img/library/congress-hall.webp',
                'Celebrations' => 'img/celebrations/celebrations-banner.webp',
                'Gallery' => 'img/library/suite-presidential-salon.webp',
                'News/Index' => 'img/library/suite-presidential-study.webp',
                'Page' => 'img/library/suite-presidential-salon.webp',
            ],
        ],
        'b' => [
            'dir' => 'B',
            'label' => 'B · Cinematic',
            'heroes' => [
                'Home' => 'img/library/spa-pool-cascade.webp',
                'About' => 'img/library/suite-presidential-lounge.webp',
                'Rooms/Index' => 'img/library/suite-presidential-study.webp',
                'Contact' => 'img/library/hotel-twilight.webp',
                'Restaurant' => 'img/library/terrace-cocktail.webp',
                'TennisRestaurant' => 'img/activities/teniszaweb.webp',
                'Congress' => 'img/library/congress-hall.webp',
                'Celebrations' => 'img/celebrations/celebrations-banner.webp',
                'Amenities' => 'img/library/spa-relax.webp',
                'Gallery' => 'img/library/suite-executive-lounge.webp',
                'News/Index' => 'img/library/suite-presidential-office.webp',
                'Page' => 'img/library/bedroom-light.webp',
            ],
        ],
    ],
];
