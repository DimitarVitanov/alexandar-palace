<?php

namespace App\Services;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Support\Locales;
use App\Support\PublicAsset;
use App\Support\SeoPages;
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
 */
class SeoService
{
    /** @var array<string, Page|null> */
    private array $pages = [];

    public function __construct(private ?SiteSettings $settings = null)
    {
        $this->settings ??= app(SiteSettings::class);
    }

    public function forPage(string $slug, array $defaults = []): array
    {
        $locale = app()->getLocale();
        $fallback = Locales::fallback();
        $registry = SeoPages::get($slug) ?? [];
        $page = $this->page($slug);

        $pick = function (string $column, string $key) use ($page, $defaults, $registry, $locale, $fallback): ?string {
            $stored = $page ? $page->getTranslations($column) : [];

            return $this->firstFilled([
                $stored[$locale] ?? null,
                $defaults[$key] ?? null,
                $registry[$key][$locale] ?? null,
                $stored[$fallback] ?? null,
                $registry[$key][$fallback] ?? null,
            ]);
        };

        $title = $pick('meta_title', 'title')
            ?? $this->firstFilled([$page?->getTranslation('title', $locale)])
            ?? $this->siteName();

        $description = $pick('meta_description', 'description')
            ?? $this->firstFilled([
                $this->settings->get('meta_description', null, $locale),
                $this->settings->get('default_meta_description', null, $locale),
            ])
            ?? '';

        $keywords = $pick('meta_keywords', 'keywords')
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

        $schema = $defaults['schema'] ?? ($slug === 'home'
            ? [$this->getWebsiteSchema(), $this->getOrganizationSchema(), $this->getHotelSchema()]
            : [$this->getBreadcrumbSchema([
                ['name' => $this->homeLabel(), 'url' => route('home')],
                ['name' => $title, 'url' => $canonical],
            ])]);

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
            'schema' => $defaults['schema'] ?? [$this->getRoomSchema($room)],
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
            'schema' => $defaults['schema'] ?? [$this->getArticleSchema($news)],
            'noindex' => (bool) ($defaults['noindex'] ?? false),
        ]);
    }

    public function getHotelSchema(): array
    {
        $s = $this->settings;

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Hotel',
            'name' => $this->siteName(),
            'description' => $s->get('meta_description') ?? $s->get('site_description', ''),
            'url' => $this->homeUrl(),
            'logo' => PublicAsset::url($s->get('logo', 'img/logo.png')),
            'image' => $this->defaultImage(),
            'telephone' => $s->get('phone', ''),
            'email' => $s->get('email', ''),
            'address' => $this->postalAddress(),
            'geo' => $this->geo(),
            'hasMap' => $s->get('map_url'),
            'priceRange' => $s->get('price_range', '€€€'),
            'starRating' => [
                '@type' => 'Rating',
                'ratingValue' => (string) $s->get('star_rating', '5'),
            ],
            'amenityFeature' => $this->getAmenities(),
            'checkinTime' => $s->get('checkin_time', '14:00'),
            'checkoutTime' => $s->get('checkout_time', '11:00'),
            'currenciesAccepted' => 'EUR, MKD',
            'paymentAccepted' => 'Cash, Credit Card, Debit Card',
            'sameAs' => $this->sameAs(),
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    public function getRoomSchema($room): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'HotelRoom',
            'name' => $room->name,
            'description' => strip_tags($room->description ?? ''),
            'image' => PublicAsset::url($room->featured_image),
            'occupancy' => [
                '@type' => 'QuantitativeValue',
                'maxValue' => $room->max_guests ?? 2,
            ],
            'bed' => [
                '@type' => 'BedDetails',
                'typeOfBed' => $room->bed_type ?? 'King',
                'numberOfBeds' => $room->beds ?? 1,
            ],
            'amenityFeature' => collect($room->amenities ?? [])->map(fn ($a) => [
                '@type' => 'LocationFeatureSpecification',
                'name' => $a,
                'value' => true,
            ])->values()->toArray(),
            'offers' => [
                '@type' => 'Offer',
                'price' => $room->price_per_night,
                'priceCurrency' => 'EUR',
                'availability' => 'https://schema.org/InStock',
                'validFrom' => now()->toIso8601String(),
            ],
        ];
    }

    public function getArticleSchema($article): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => strip_tags($article->excerpt ?? $article->content ?? ''),
            'image' => PublicAsset::url($article->featured_image) ?? $this->defaultImage(),
            'datePublished' => $article->published_at?->toIso8601String(),
            'dateModified' => $article->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => $this->siteName(),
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
                '@id' => url()->current(),
            ],
        ];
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

    public function getLocalBusinessSchema(): array
    {
        $s = $this->settings;

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LodgingBusiness',
            'name' => $this->siteName(),
            'description' => $s->get('meta_description') ?? $s->get('site_description', ''),
            'url' => $this->homeUrl(),
            'image' => $this->defaultImage(),
            'telephone' => $s->get('phone', ''),
            'email' => $s->get('email', ''),
            'address' => $this->postalAddress(),
            'geo' => $this->geo(),
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    /**
     * WebSite schema. (The SearchAction pointing to a non-existent /search was removed.)
     */
    public function getWebsiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $this->siteName(),
            'url' => $this->homeUrl(),
            'inLanguage' => Locales::all(),
        ];
    }

    public function getOrganizationSchema(): array
    {
        $s = $this->settings;

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $this->siteName(),
            'url' => $this->homeUrl(),
            'logo' => PublicAsset::url($s->get('logo', 'img/logo.png')),
            'contactPoint' => array_filter([
                '@type' => 'ContactPoint',
                'telephone' => $s->get('phone', ''),
                'email' => $s->get('email', ''),
                'contactType' => 'reservations',
                'availableLanguage' => array_values(array_map(fn (array $def) => $def['label'], Locales::definitions())),
            ]),
            'sameAs' => $this->sameAs(),
        ], fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    // ------------------------------------------------------------------ helpers

    private function page(string $slug): ?Page
    {
        if (! array_key_exists($slug, $this->pages)) {
            $this->pages[$slug] = Page::query()->where('slug', $slug)->first();
        }

        return $this->pages[$slug];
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

    private function siteName(): string
    {
        return (string) ($this->settings->get('site_name') ?? config('app.name'));
    }

    private function homeUrl(): string
    {
        return rtrim(url('/'), '/').'/';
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

        if (! $lat || ! $lng) {
            return null;
        }

        return [
            '@type' => 'GeoCoordinates',
            'latitude' => $lat,
            'longitude' => $lng,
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

    private function getAmenities(): array
    {
        $amenities = [
            'Free WiFi',
            'Swimming Pool',
            'Spa',
            'Restaurant',
            'Bar',
            'Room Service',
            'Parking',
            'Air Conditioning',
            'Fitness Center',
            'Conference Rooms',
        ];

        return collect($amenities)->map(fn ($a) => [
            '@type' => 'LocationFeatureSpecification',
            'name' => $a,
            'value' => true,
        ])->toArray();
    }
}
