{{-- Design B · Cinematic: dark canvas before the app paints, and the Jost font for this language --}}
<meta name="theme-color" content="#0c0b0a">
<style>html[data-design=b]{background:#0c0b0a;color-scheme:dark}</style>
@php
    $bFonts = [];
    try {
        $bFonts[] = \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource-variable/jost/files/jost-latin-wght-normal.woff2');
        if (app()->getLocale() === 'mk') {
            $bFonts[] = \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource-variable/jost/files/jost-cyrillic-wght-normal.woff2');
        }
    } catch (\Throwable $e) {
        $bFonts = [];
    }
@endphp
@foreach ($bFonts as $bFont)
    <link rel="preload" as="font" type="font/woff2" href="{{ $bFont }}" crossorigin>
@endforeach
