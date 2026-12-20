<!DOCTYPE html>
@php
    $isAdmin = str_starts_with($page['component'], 'Admin/');
    // Public design (config/designs.php): classic, or a redesign under resources/js/Designs
    $design = $isAdmin ? 'classic' : \App\Support\Design::current();
    $classic = $design === 'classic';
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" data-design="{{ $design }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Hero image (Largest Contentful Paint): preloaded here so it downloads
        // alongside the JavaScript, and passed to the page as the `lcp` prop.
        $lcp = $isAdmin ? null : \App\Support\HeroImage::forPage($page['component'], $page['props']);
        if ($lcp) {
            $page['props']['lcp'] = $lcp;
        }
    @endphp

    @if ($lcp)
        <link rel="preload" as="image" fetchpriority="high" href="{{ $lcp['src'] }}" @if ($lcp['srcset']) imagesrcset="{{ $lcp['srcset'] }}" imagesizes="{{ $lcp['sizes'] }}" @endif>
    @endif
    @if (! $isAdmin && $classic)
        <link rel="preload" as="font" type="font/woff2" href="/assets/paradise/fonts/montserrat-{{ app()->getLocale() === 'mk' ? 'cyrillic' : 'latin' }}-wght-normal.woff2" crossorigin>
    @endif

    @if (! $isAdmin && ! $classic && view()->exists("partials.design-head-{$design}"))
        {{-- Design-specific head tags (font preloads, theme colour) --}}
        @include("partials.design-head-{$design}")
    @endif

    @unless ($isAdmin)
        @include('partials.seo-head')
        {{-- The text version for crawlers (partials.crawler-content) is never shown to visitors --}}
        <style>.crawler-content{display:none}</style>
    @endunless
    @inertiaHead

    @if ($classic && $page['component'] === 'MenuOfTheDay')
        {{-- Page-specific stylesheet (has global rules, so not bundled); loaded up front to avoid a layout jump --}}
        <link rel="stylesheet" href="{{ asset('assets/paradise/css/day_menu.css') }}" data-day-menu="true">
    @endif

    <link rel="shortcut icon" href="{{ asset('assets/paradise/img/favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('assets/paradise/img/apple-touch-icon-57x57-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/paradise/img/apple-touch-icon-72x72-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/paradise/img/apple-touch-icon-114x114-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/paradise/img/apple-touch-icon-144x144-precomposed.png') }}">

    {{-- One bundled stylesheet (Tailwind + the design's CSS) and the scripts for this page --}}
    @vite(['resources/js/app.js', $isAdmin ? "resources/js/Pages/{$page['component']}.vue" : \App\Support\Design::pagePath($page['component'])])
</head>
<body class="@yield('body_class', '')">
    @inertia
    @unless ($isAdmin)
        @include('partials.crawler-content')
    @endunless

    @if (! $isAdmin && $classic)
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102" aria-hidden="true">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
            </svg>
        </div>
    @endif
</body>
</html>
