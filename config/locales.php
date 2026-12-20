<?php

/*
|--------------------------------------------------------------------------
| Content locales
|--------------------------------------------------------------------------
|
| Every locale the public site is translated into. The admin CMS edits all
| of them (LocaleInput tabs, Translations screen, SEO screen) and the
| translatable JSON columns ({"en": "...", "mk": "...", ...}) may contain any
| of these keys. Missing / empty locales fall back to `fallback`.
|
| Keep resources/js/Components/Admin/locales.js in sync with this list
| (a feature test asserts both lists match).
|
*/

return [

    'default' => 'en',

    'fallback' => 'en',

    'supported' => [
        'en' => ['label' => 'English', 'native' => 'English', 'og' => 'en_US'],
        'mk' => ['label' => 'Macedonian', 'native' => 'Македонски', 'og' => 'mk_MK'],
        'sr' => ['label' => 'Serbian', 'native' => 'Srpski', 'og' => 'sr_RS'],
        'tr' => ['label' => 'Turkish', 'native' => 'Türkçe', 'og' => 'tr_TR'],
        'sq' => ['label' => 'Albanian', 'native' => 'Shqip', 'og' => 'sq_AL'],
    ],

];
