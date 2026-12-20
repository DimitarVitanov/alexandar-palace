{{-- Design A · Grand Luxury: navy browser chrome, and the Playfair Display file this language needs for the hero headline --}}
<meta name="theme-color" content="#0f1c2e">
@php
    $aFonts = [];
    try {
        $aSubset = app()->getLocale() === 'mk' ? 'cyrillic' : 'latin';
        $aFonts[] = \Illuminate\Support\Facades\Vite::asset("node_modules/@fontsource-variable/playfair-display/files/playfair-display-{$aSubset}-wght-normal.woff2");
    } catch (\Throwable $e) {
        $aFonts = []; // not in the Vite manifest: the font still loads from the stylesheet
    }
@endphp
@foreach ($aFonts as $aFont)
    <link rel="preload" as="font" type="font/woff2" href="{{ $aFont }}" crossorigin>
@endforeach
