{{-- Design B: preload the display face (Unbounded) used by the hero wordmark, so the oversized
     type paints in its own font. Latin subset, or Cyrillic for Macedonian. The file is bundled
     by Vite from @fontsource-variable/unbounded (resources/css/designs/b.css). --}}
@php
    $bSubset = app()->getLocale() === 'mk' ? 'cyrillic' : 'latin';
    $bFontFile = "unbounded-{$bSubset}-wght-normal";
    $bFontUrl = null;
    if (is_file(public_path('hot'))) {
        $bFontUrl = rtrim(trim((string) file_get_contents(public_path('hot'))), '/')."/node_modules/@fontsource-variable/unbounded/files/{$bFontFile}.woff2";
    } else {
        $bMatch = glob(public_path("build/assets/{$bFontFile}-*.woff2"))[0] ?? null;
        $bFontUrl = $bMatch ? '/build/assets/'.basename($bMatch) : null;
    }
@endphp
@if ($bFontUrl)
    <link rel="preload" as="font" type="font/woff2" href="{{ $bFontUrl }}" crossorigin>
@endif
