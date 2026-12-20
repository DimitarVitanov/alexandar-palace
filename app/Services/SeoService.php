<?php

namespace App\Services;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Support\SeoPages;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * SEO meta + schema.org JSON-LD for the public pages.
 *
 * forPage('about') returns the exact `seo` prop shape consumed by
 * resources/js/Components/Frontend/Layout.vue:
 *
 * [
 *   'title'         => 'About Us',                 // WITHOUT the site name (app.js appends it)
 *   'description'   => '...',
 *   'keywords'      => '...',
 *   'image'         => 'https://host/assets/paradise/img/...jpg',   // always absolute
 *   'canonical'     => 'https://host/about',
 *   'alternateUrls' => ['en' => 'https://host/about?locale=en', 'mk' => ..., 'sr' => ..., 'tr' => ..., 'sq' => ...],
 *   'schema'        => [ ...JSON-LD objects ],
 *   'noindex'       => false,
 *   'noIndex'       => false,                      // alias = Layout.vue prop name
 *   'site_name'     => 'Alexandar Palace',
 *   'locale'        => 'en',
 * ]
 *
 * Priority per field: admin value for the current locale -> $defaults passed by
 * the controller -> registry default (App\Support\SeoPages) for the current
 * locale -> admin value in English -> registry default in English -> global
 * SEO settings.
 *
 * Structured data only states facts from the database and Admin -> Settings
 * (via HotelFacts): one Hotel entity (@id {home}#hotel) with its restaurants,
 * venues, spa and courts, plus breadcrumbs, rooms and articles on inner pages.
 */
class SeoService
{
    /** @var array<string, Page|null> */
    private array $pages = [];

    /** @var array<string, Page|null>|null */
    private ?array $indexable = null;

    private ?HotelFacts $facts = null;

    public function __construct(private ?SiteSettings $settings = null)
    {
        $this->settings ??= app(SiteSettings::class);
    }

    public function forPage(string $slug, array $defaults = []): array
    {
        $locale = app()->getLocale();
        $registry = SeoPages::get($slug) ?? [];
        $page = $this->page($slug);

        $title = $this->pageText($slug, 'meta_title', 'title', $locale, $defaults)
            ?? $this->firstFilled([$page?->getTranslation('title', $locale)])
            ?? $this->siteName();

        $description = $this->pageText($slug, 'meta_description', 'description', $locale, $defaults)
            ?? $this->firstFilled([
                $this->settings->get('meta_description', null, $locale),
                $this->settings->get('default_meta_description', null, $locale),
            ])
            ?? '';

        $keywords = $this->pageText($slug, 'meta_keywords', 'keywords', $locale, $defaults)
            ?? (string) $this->settings->get('meta_keywords', '', $locale);

        $image = $this->imageUrl([
            $page?->meta_image,
            $defaults['image'] ?? null,
            $page?->featured_image,
            $registry['image'] ?? null,
        ]);

        $canonical = $this->canonical(
            $page?->canonical_url,
            $defaults['canonical'] ?? null,
            SeoPages::url($slug)
        );

        $noindex = (bool) ($page ? $page->noindex : ($registry['noindex'] ?? false))
            || (bool) ($defaults['noindex'] ?? false);

        $breadcrumb = fn () => $this->getBreadcrumbSchema([
            ['name' => $this->homeLabel(), 'url' => $this->localeUrl(route('home'), $locale)],
            ['name' => SeoPages::has($slug) ? $this->facts()->pageLabel($slug, $locale) : $this->clean($title), 'url' => $canonical],
        ]);

        $schema = $defaults['schema'] ?? match ($slug) {
            'home' => [$this->getWebsiteSchema(), $this->getHotelSchema()],
            // The contact page states the hotel's name, address and phone (NAP)
            'contacts' => [$this->getHotelSchema(), $breadcrumb()],
            default => [$breadcrumb(), ...$this->getFacilitySchemas($slug)],
        };

        return $this->build($defaults, [
            'title' => $this->clean($title),
            'description' => $this->clean($description),
            'keywords' => $this->clean($keywords),
            'image' => $image,
            'canonical' => $canonical,
            'alternateUrls' => $this->alternateUrls($canonical),
            'schema' => $schema,
            'noindex' => $noindex,
        ]);
    }

    /**
     * Title and description of a registered page in one language, without
     * controller defaults (for crawler summaries, llms.txt and schema).
     *
     * @return array{title: string, description: string}
     */
    public function pageMeta(string $slug, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return [
            'title' => $this->clean($this->pageText($slug, 'meta_title', 'title', $locale)
                ?? $this->firstFilled([$this->page($slug)?->getTranslation('title', $locale)])
                ?? $this->siteName($locale)),
            'description' => $this->clean($this->pageText($slug, 'meta_description', 'description', $locale) ?? ''),
        ];
    }

    /**
     * Registered pages search engines may index: listed in the sitemap, route exists,
     * not set to noindex or inactive in Admin -> SEO. In registry order.
     *
     * @return array<string, Page|null>
     */
    public function indexablePages(): array
    {
        if ($this->indexable !== null) {
            return $this->indexable;
        }

        $rows = Page::query()->whereIn('slug', SeoPages::slugs())->get()->keyBy('slug');
        $this->indexable = [];

        foreach (SeoPages::all() as $slug => $definition) {
            /** @var Page|null $page */
            $page = $rows->get($slug);
            $this->pages[$slug] = $page;

            if (! $definition['sitemap'] || ! Route::has($definition['route'])) {
                continue;
            }

            if ($page && ($page->noindex || ! $page->is_active)) {
                continue;
            }

            $this->indexable[$slug] = $page;
        }

        return $this->indexable;
    }

    /**
     * Facts about the hotel (rooms, hours, facilities...) from the database and settings.
     */
    public function facts(): HotelFacts
    {
        return $this->facts ??= new HotelFacts($this, $this->settings);
    }

    /**
     * Same shape as forPage() for a room detail page (uses the room's own SEO fields).
     */
    public function forRoom(Room $room, array $defaults = []): array
    {
        $locale = app()->getLocale();
        $name = (string) ($room->getTranslation('name', $locale) ?? '');
        $canonical = $this->canonical(null, $defaults['canonical'] ?? null, route('rooms.show', $room));
        $title = $this->firstFilled([$room->getTranslation('meta_title', $locale), $defaults['title'] ?? null, $name]) ?? $this->siteName();

        return $this->build($defaults, [
            'title' => $this->clean($title),
            'description' => $this->clean($this->firstFilled([
                $room->getTranslation('meta_description', $locale),
                $defaults['description'] ?? null,
                Str::limit(strip_tags((string) $room->getTranslation('short_description', $locale) ?: (string) $room->getTranslation('description', $locale)), 160),
            ]) ?? ''),
            'keywords' => $this->clean($this->firstFilled([
                $room->getTranslation('meta_keywords', $locale),
                $defaults['keywords'] ?? null,
            ]) ?? ''),
            'image' => $this->imageUrl([$defaults['image'] ?? null, $room->featured_image]),
            'canonical' => $canonical,
            'alternateUrls' => $this->alternateUrls($canonical),
            'schema' => $defaults['schema'] ?? [
                $this->getBreadcrumbSchema([
                    ['name' => $this->homeLabel(), 'url' => $this->localeUrl(route('home'), $locale)],
                    ['name' => $this->facts()->pageLabel('rooms', $locale), 'url' => $this->localeUrl(route('rooms.index'), $locale)],
                    ['name' => $this->clean($name), 'url' => $canonical],
                ]),
                ...$this->getRoomSchema($room),
            ],
            'noindex' => (bool) ($defaults['noindex'] ?? false),
        ]);
    }

    /**
     * Same shape as forPage() for a news article (adds ogType/publishedTime/modifiedTime/section).
     */
    public function forNews(News $news, array $defaults = []): array
    {
        $locale = app()->getLocale();
        $headline = (string) ($news->getTranslation('title', $locale) ?? '');
        $canonical = $this->canonical(null, $defaults['canonical'] ?? null, route('news.show', $news));

        return $this->build($defaults + [
            'ogType' => 'article',
            'publishedTime' => $news->published_at?->toIso8601String(),
            'modifiedTime' => $news->updated_at?->toIso8601String(),
            'section' => $news->category,
        ], [
            'title' => $this->clean($this->firstFilled([$news->getTranslation('meta_title', $locale), $defaults['title'] ?? null, $headline]) ?? $this->siteName()),
            'description' => $this->clean($this->firstFilled([
                $news->getTranslation('meta_description', $locale),
                $defaults['description'] ?? null,
                Str::limit(strip_tags((string) ($news->getTranslation('excerpt', $locale) ?: $news->getTranslation('content', $locale))), 160),
            ]) ?? ''),
            'keywords' => $this->clean($this->firstFilled([
                $news->getTranslation('meta_keywords', $locale),
                $defaults['keywords'] ?? null,
            ]) ?? ''),
            'image' => $this->imageUrl([$defaults['image'] ?? null, $news->featured_image]),
            'canonical' => $canonical,
            'alternateUrls' => $this->alternateUrls($canonical),
            'schema' => $defaults['schema'] ?? [
                $this->getBreadcrumbSchema([
                    ['name' => $this->homeLabel(), 'url' => $this->localeUrl(route('home'), $locale)],
                    ['name' => $this->facts()->pageLabel('news', $locale), 'url' => $this->localeUrl(route('news.index'), $locale)],
                    ['name' => $this->clean($headline), 'url' => $canonical],
                ]),
                $this->getArticleSchema($news, $canonical),
            ],
            'noindex' => (bool) ($defaults['noindex'] ?? false),
        ]);
    }

    /**
     * The hotel (home and contact pages). Every value comes from Admin -> Settings or the
     * database; empty ones are left out rather than guessed.
     */
    public function getHotelSchema(): array
    {
        $s = $this->settings;
        $locale = app()->getLocale();
        $facts = $this->facts();
        $starRating = $s->get('star_rating');

        return $this->filled([
            '@context' => 'https://schema.org',
            '@type' => 'Hotel',
            '@id' => $this->hotelId(),
            'name' => $this->siteName(),
            'alternateName' => $this->alternateNames(),
            'description' => $this->firstFilled([
                $this->pageMeta('home', $locale)['description'],
                $s->get('meta_description', null, $locale),
                $s->get('site_description', null, $locale),
            ]),
            'url' => $this->homeUrl(),
            'logo' => PublicAsset::url($s->get('logo', 'img/logo.png')),
            'image' => $this->defaultImage(),
            'telephone' => $s->get('phone'),
            'email' => $s->get('email'),
            'address' => $this->postalAddress(),
            'geo' => $this->geo(),
            'hasMap' => $s->get('map_url'),
            'checkinTime' => $s->get('checkin_time'),
            'checkoutTime' => $s->get('checkout_time'),
            'priceRange' => $facts->priceRange() ?? $s->get('price_range'),
            'starRating' => $starRating ? ['@type' => 'Rating', 'ratingValue' => (string) $starRating] : null,
            'amenityFeature' => $this->amenityFeatures($facts->hotelAmenities($locale)),
            'containsPlace' => array_map(fn (array $facility) => $this->facilitySchema($facility, false), $facts->facilities($locale)),
            'contactPoint' => array_values(array_filter([
                $this->filled(['@type' => 'ContactPoint', 'contactType' => 'reservations', 'telephone' => $s->get('phone'), 'email' => $s->get('email')]),
                $s->get('email_sales') ? ['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => $s->get('email_sales')] : null,
            ])),
            'sameAs' => $this->sameAs(),
        ]);
    }

    /**
     * The restaurant / venue / spa entities shown on a facility page (none for other pages).
     */
    public function getFacilitySchemas(string $slug): array
    {
        return collect($this->facts()->facilities(app()->getLocale()))
            ->where('page', $slug)
            ->map(fn (array $facility) => $this->facilitySchema($facility, true))
            ->values()
            ->all();
    }

    /**
     * A room type and its nightly rate: HotelRoom + an Offer for it (offers isn't a
     * property of HotelRoom, so the Offer points to the room with itemOffered).
     */
    public function getRoomSchema(Room $room): array
    {
        $locale = app()->getLocale();
        $facts = $this->facts()->room($room, $locale);
        $id = route('rooms.show', $room).'#room';

        $hotelRoom = $this->filled([
            '@context' => 'https://schema.org',
            '@type' => 'HotelRoom',
            '@id' => $id,
            'name' => $facts['name'],
            'description' => Str::limit($this->facts()->clean($room->getTranslation('description', $locale) ?: $room->getTranslation('short_description', $locale)), 500),
            'url' => $facts['url'],
            'image' => PublicAsset::url($room->featured_image),
            'floorSize' => $facts['square_meters'] ? ['@type' => 'QuantitativeValue', 'value' => $facts['square_meters'], 'unitCode' => 'MTK'] : null,
            'occupancy' => $facts['max_guests'] ? ['@type' => 'QuantitativeValue', 'maxValue' => $facts['max_guests']] : null,
            'numberOfBedrooms' => $facts['bedrooms'],
            'numberOfBathroomsTotal' => $facts['bathrooms'],
            'bed' => $facts['bed_type'] ? ['@type' => 'BedDetails', 'typeOfBed' => $facts['bed_type']] : null,
            'amenityFeature' => $this->amenityFeatures($facts['amenities']),
            'containedInPlace' => ['@id' => $this->hotelId()],
        ]);

        if (! $facts['price']) {
            return [$hotelRoom];
        }

        return [$hotelRoom, [
            '@context' => 'https://schema.org',
            '@type' => 'Offer',
            'name' => $facts['name'],
            'url' => $facts['url'],
            'itemOffered' => ['@id' => $id],
            'offeredBy' => ['@id' => $this->hotelId()],
            'priceCurrency' => 'EUR',
            'price' => $facts['price'],
            'priceSpecification' => [
                '@type' => 'UnitPriceSpecification',
                'price' => $facts['price'],
                'priceCurrency' => 'EUR',
                'unitCode' => 'DAY',
                'unitText' => 'night',
            ],
        ]];
    }

    public function getArticleSchema($article, ?string $url = null): array
    {
        $url ??= url()->current();

        return $this->filled([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $this->clean($article->title),
            'description' => Str::limit($this->clean($article->excerpt ?: $article->content), 300),
            'image' => PublicAsset::url($article->featured_image) ?? $this->defaultImage(),
            'datePublished' => $article->published_at?->toIso8601String(),
            'dateModified' => $article->updated_at?->toIso8601String(),
            'inLanguage' => app()->getLocale(),
            'url' => $url,
            'author' => [
                '@type' => 'Organization',
                'name' => $this->siteName(),
                'url' => $this->homeUrl(),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $this->siteName(),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => PublicAsset::url($this->settings->get('logo', 'img/logo.png')),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
        ]);
    }

    public function getBreadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $index) => array_filter([
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? null,
            ], fn ($value) => $value !== null))->toArray(),
        ];
    }

    public function getFAQSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->toArray(),
        ];
    }

    /**
     * WebSite schema (home page): name + alternateName feed Google's site name.
     * (The SearchAction pointing to a non-existent /search was removed.)
     */
    public function getWebsiteSchema(): array
    {
        return $this->filled([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $this->homeUrl().'#website',
            'name' => $this->siteName(),
            'alternateName' => $this->alternateNames(),
            'url' => $this->homeUrl(),
            'inLanguage' => Locales::all(),
            'publisher' => ['@id' => $this->hotelId()],
        ]);
    }

    // ------------------------------------------------------------------ helpers

    private function page(string $slug): ?Page
    {
        if (! array_key_exists($slug, $this->pages)) {
            $this->pages[$slug] = Page::query()->where('slug', $slug)->first();
        }

        return $this->pages[$slug];
    }

    /**
     * One translatable SEO field of a registered page (see the priority in the class doc).
     */
    private function pageText(string $slug, string $column, string $key, string $locale, array $defaults = []): ?string
    {
        $page = $this->page($slug);
        $registry = SeoPages::get($slug) ?? [];
        $fallback = Locales::fallback();
        $stored = $page ? $page->getTranslations($column) : [];

        return $this->firstFilled([
            $stored[$locale] ?? null,
            $defaults[$key] ?? null,
            $registry[$key][$locale] ?? null,
            $stored[$fallback] ?? null,
            $registry[$key][$fallback] ?? null,
        ]);
    }

    private function build(array $defaults, array $core): array
    {
        $core['noIndex'] = $core['noindex'];
        $core['site_name'] = $this->siteName();
        $core['locale'] = app()->getLocale();

        // Extra keys passed by controllers (ogType, publishedTime, tags, ...) are kept.
        $extra = array_diff_key($defaults, $core);

        return $core + $extra;
    }

    private function firstFilled(array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        return null;
    }

    /**
     * Drops null / '' / [] values (schema.org objects never contain empty properties).
     */
    private function filled(array $values): array
    {
        return array_filter($values, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    private function clean(?string $value): string
    {
        return Str::squish(strip_tags((string) $value));
    }

    private function imageUrl(array $candidates): string
    {
        foreach ($candidates as $candidate) {
            $url = PublicAsset::url(is_string($candidate) ? $candidate : null);

            if ($url) {
                return $url;
            }
        }

        return $this->defaultImage();
    }

    public function defaultImage(): string
    {
        return PublicAsset::url($this->settings->get('og_image'))
            ?? PublicAsset::url(config('seo.default_image'))
            ?? asset('assets/paradise/img/hero_home_1.jpg');
    }

    /**
     * The page's URL in the current language. Every language version is its own
     * canonical; pointing them all at the English URL would make search engines
     * fold the translations into it and never index them.
     */
    private function canonical(?string ...$candidates): string
    {
        $url = url()->current();

        foreach ($candidates as $candidate) {
            $candidate = is_string($candidate) ? trim($candidate) : '';

            if ($candidate !== '') {
                $url = preg_match('#^https?://#i', $candidate) ? $candidate : url($candidate);
                break;
            }
        }

        return $this->localeUrl($url, app()->getLocale());
    }

    /**
     * hreflang URLs: the plain URL for the default language, ?locale=xx for the others.
     */
    public function alternateUrls(string $canonical): array
    {
        $urls = [];

        foreach (Locales::all() as $locale) {
            $urls[$locale] = $this->localeUrl($canonical, $locale);
        }

        return $urls;
    }

    /**
     * URL of a page in one language (SetLocale applies ?locale=xx). URLs on other
     * hosts, e.g. a canonical set in the admin, are returned unchanged.
     */
    public function localeUrl(string $url, string $locale): string
    {
        if (parse_url($url, PHP_URL_HOST) !== parse_url(url('/'), PHP_URL_HOST)) {
            return $url;
        }

        $base = strtok($url, '?');

        if (parse_url($base, PHP_URL_PATH) === null) {
            $base .= '/'; // https://host/?locale=mk, not https://host?locale=mk
        }

        return $locale === Locales::fallback() || ! Locales::isSupported($locale)
            ? $base
            : $base.'?locale='.$locale;
    }

    private function siteName(?string $locale = null): string
    {
        return (string) ($this->settings->get('site_name', null, $locale) ?? config('app.name'));
    }

    /**
     * Other names the hotel is known and searched by (all languages + Admin -> Settings
     * "Other names"), without the name used in `name`.
     */
    private function alternateNames(): array
    {
        return array_values(array_diff($this->facts()->names(), [$this->siteName()]));
    }

    private function homeUrl(): string
    {
        return rtrim(url('/'), '/').'/';
    }

    /**
     * Stable id of the hotel entity, so every page's schema refers to the same hotel.
     */
    private function hotelId(): string
    {
        return $this->homeUrl().'#hotel';
    }

    private function homeLabel(): string
    {
        $page = $this->page('home');

        return (string) ($page?->getTranslation('title') ?: 'Home');
    }

    private function postalAddress(): array
    {
        $address = (string) $this->settings->get('address', '', Locales::fallback());

        return array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => trim(explode(',', $address, 2)[0]),
            'addressLocality' => $this->settings->get('city', 'Skopje'),
            'postalCode' => $this->settings->get('postal_code', ''),
            'addressCountry' => $this->settings->get('country', 'MK'),
        ], fn ($value) => $value !== null && $value !== '');
    }

    private function geo(): ?array
    {
        $lat = $this->settings->get('latitude');
        $lng = $this->settings->get('longitude');

        if (! is_numeric($lat) || ! is_numeric($lng)) {
            return null;
        }

        return [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $lat,
            'longitude' => (float) $lng,
        ];
    }

    private function sameAs(): array
    {
        return array_values(array_filter(
            array_map(fn (string $key) => $this->settings->get($key), [
                'facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url', 'youtube_url', 'tripadvisor_url',
            ]),
            fn ($url) => is_string($url) && preg_match('#^https?://#i', $url)
        ));
    }

    /**
     * @param  array<int, string>  $labels
     */
    private function amenityFeatures(array $labels): array
    {
        return array_map(fn (string $label) => [
            '@type' => 'LocationFeatureSpecification',
            'name' => $label,
            'value' => true,
        ], array_values($labels));
    }

    /**
     * Restaurant / EventVenue / DaySpa ... of the hotel. Standalone (on its own page) it
     * also names the hotel it is in and the address; nested in the Hotel it doesn't.
     */
    private function facilitySchema(array $facility, bool $standalone): array
    {
        return $this->filled([
            '@context' => $standalone ? 'https://schema.org' : null,
            '@type' => $facility['type'],
            '@id' => $facility['id'],
            'name' => $facility['name'],
            'description' => $facility['description'],
            'url' => $facility['url'],
            'telephone' => $facility['telephone'],
            'address' => $standalone && $facility['type'] !== 'EventVenue' ? $this->postalAddress() : null,
            'openingHoursSpecification' => array_map(fn (array $hours) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $hours['days'],
                'opens' => $hours['opens'],
                'closes' => $hours['closes'],
            ], $facility['hours']),
            'containedInPlace' => $standalone ? ['@id' => $this->hotelId()] : null,
        ]);
    }
}
