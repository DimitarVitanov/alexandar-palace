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

    'designs' => [
        'classic' => ['dir' => null, 'label' => 'Classic'],
        'a' => ['dir' => 'A', 'label' => 'A · Editorial'],
        'b' => ['dir' => 'B', 'label' => 'B · Contemporary'],
    ],
];
