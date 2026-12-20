{{--
    SEO tags in the HTML itself, for crawlers and link previews that don't run JavaScript.
    Mirrors Layout.vue's <Head>. data-inertia marks them as Inertia-managed, so on load
    the client replaces them with its own tags instead of duplicating them.
--}}
@php
    $seo = is_array($page['props']['seo'] ?? null) ? $page['props']['seo'] : [];
    $siteName = $seo['site_name'] ?? ($page['props']['site']['site_name'] ?? config('app.name'));
    $title = trim((string) ($seo['title'] ?? ''));
    $title = $title === '' ? $siteName : (str_contains($title, $siteName) ? $title : "{$title} - {$siteName}");
    $description = trim((string) ($seo['description'] ?? ''));
    $keywords = trim((string) ($seo['keywords'] ?? ''));
    $canonical = $seo['canonical'] ?? null;
    $image = $seo['image'] ?? ($seo['default_image'] ?? null);
    $alternates = is_array($seo['alternateUrls'] ?? null) ? $seo['alternateUrls'] : [];
    $noindex = (bool) ($seo['noindex'] ?? false);
    $schema = $seo['schema'] ?? null;
    $locale = app()->getLocale();
    $ogLocale = fn (string $code) => config("locales.supported.{$code}.og", 'en_US');
@endphp
<title>{{ $title }}</title>
@if ($description !== '')
<meta data-inertia="ssr" name="description" content="{{ $description }}">
@endif
@if ($keywords !== '')
<meta data-inertia="ssr" name="keywords" content="{{ $keywords }}">
@endif
<meta data-inertia="ssr" name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
@if ($canonical)
<link data-inertia="ssr" rel="canonical" href="{{ $canonical }}">
@endif
<meta data-inertia="ssr" property="og:type" content="website">
<meta data-inertia="ssr" property="og:site_name" content="{{ $siteName }}">
<meta data-inertia="ssr" property="og:title" content="{{ $title }}">
@if ($description !== '')
<meta data-inertia="ssr" property="og:description" content="{{ $description }}">
@endif
@if ($image)
<meta data-inertia="ssr" property="og:image" content="{{ $image }}">
@endif
@if ($canonical)
<meta data-inertia="ssr" property="og:url" content="{{ $canonical }}">
@endif
<meta data-inertia="ssr" property="og:locale" content="{{ $ogLocale($locale) }}">
@foreach (array_keys($alternates) as $code)
@continue($code === $locale)
<meta data-inertia="ssr" property="og:locale:alternate" content="{{ $ogLocale($code) }}">
@endforeach
<meta data-inertia="ssr" name="twitter:card" content="summary_large_image">
<meta data-inertia="ssr" name="twitter:title" content="{{ $title }}">
@if ($description !== '')
<meta data-inertia="ssr" name="twitter:description" content="{{ $description }}">
@endif
@if ($image)
<meta data-inertia="ssr" name="twitter:image" content="{{ $image }}">
@endif
@foreach ($alternates as $code => $url)
<link data-inertia="ssr" rel="alternate" hreflang="{{ $code }}" href="{{ $url }}">
@endforeach
@if ($alternates)
<link data-inertia="ssr" rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Support\Locales::fallback()] ?? $canonical }}">
@endif
@if ($schema)
<script data-inertia="ssr" type="application/ld+json">{!! json_encode(array_is_list((array) $schema) ? $schema : [$schema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
