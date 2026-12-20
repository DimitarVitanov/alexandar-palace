<?php

namespace App\Services;

use App\Models\News;
use App\Models\Room;
use App\Support\Locales;
use App\Support\UiText;
use Illuminate\Support\Str;
use Throwable;

/**
 * Plain-HTML summary of a public page (partials/crawler-content.blade.php) for crawlers
 * and AI assistants that don't run JavaScript (GPTBot, ClaudeBot, PerplexityBot...):
 * the page's heading and description, the texts and facts the page itself shows (CMS
 * sections, Admin -> Translations texts, rooms, hours, courts, the article...), the
 * footer's contact details and links to every public page in the same language.
 *
 * forPage() returns null for admin pages, or if anything goes wrong (a summary must
 * never break the page):
 *
 * [
 *   'heading'   => 'Congress & Conference Center in Skopje',
 *   'intro'     => ['paragraph', ...],
 *   'sections'  => [['heading' => ?string, 'paragraphs' => [...], 'items' => [['label', 'url' => ?, 'text' => ?], ...]], ...],
 *   'contact'   => ['heading', 'name', 'address', 'phone', 'phone_href', 'emails' => [...], 'social' => [...], ...],
 *   'links'     => [['label' => 'Rooms & Suites', 'url' => 'https://host/rooms?locale=mk'], ...],
 *   'languages' => [['code' => 'mk', 'label' => 'Македонски', 'url' => ...], ...],
 * ]
 */
class CrawlerContent
{
    private const NEWS_LENGTH = 2500;

    private HotelFacts $facts;

    private string $locale;

    public function __construct(private SeoService $seo)
    {
        $this->facts = $seo->facts();
    }

    public function forPage(string $component, array $props): ?array
    {
        if ($component === '' || str_starts_with($component, 'Admin/')) {
            return null;
        }

        try {
            return $this->build($component, $props);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    private function build(string $component, array $props): array
    {
        $this->locale = app()->getLocale();
        $seo = is_array($props['seo'] ?? null) ? $props['seo'] : [];

        $page = [
            'heading' => $this->text($seo['title'] ?? null) ?: $this->facts->contact($this->locale)['name'],
            'intro' => array_filter([$this->text($seo['description'] ?? null)]),
            'sections' => [],
        ];

        $page = match ($component) {
            'Home' => $this->home($page, $props),
            'Rooms/Index', 'Booking' => $this->withSections($page, [$this->roomsSection()]),
            'Rooms/Show' => $this->room($page, $props),
            'Restaurant' => $this->restaurant($page),
            'TennisRestaurant' => $this->tennisRestaurant($page),
            'Congress' => $this->congress($page),
            'Celebrations' => $this->celebrations($page),
            'Activities' => $this->activities($page),
            'News/Index' => $this->newsIndex($page, $props),
            'News/Show' => $this->article($page, $props),
            'Contact' => $this->withSections($page, [$this->hoursSection(['reception'])]),
            'Page' => $this->cmsPage($page, $props),
            default => $page,
        };

        return $page + [
            'contact' => $this->contact(),
            'links' => array_values(array_map(
                fn (array $link) => ['label' => $link['label'], 'url' => $link['url']],
                $this->facts->pages($this->locale)
            )),
            'languages' => $this->languages($seo),
        ];
    }

    // ------------------------------------------------------------------ pages

    private function home(array $page, array $props): array
    {
        $sections = $this->cmsSections($props['sections'] ?? []);

        return $this->withSections($page, [
            $this->cmsSection($sections['about'] ?? null),
            $this->roomsSection(UiText::get('home.rooms_title', $this->locale)),
            $this->cmsListSection($sections['facilities'] ?? null),
            $this->section(UiText::get('restaurant.title', $this->locale), [UiText::get('restaurant.description', $this->locale)]),
            $this->section(UiText::get('home.activities_sport', $this->locale), [UiText::get('home.activities_sport_desc', $this->locale)]),
            $this->section(UiText::get('home.activities_spa', $this->locale), [UiText::get('home.activities_spa_desc', $this->locale)]),
            $this->section(UiText::get('home.news_title', $this->locale), [], collect($props['news'] ?? [])
                ->map(fn ($news) => $this->newsItem($news))
                ->filter()
                ->all()),
        ]);
    }

    private function room(array $page, array $props): array
    {
        $room = Room::query()->find(data_get($props, 'room.id'));

        if (! $room) {
            return $page;
        }

        $facts = $this->facts->room($room, $this->locale);
        $label = fn (string $key) => $this->facts->label($key, $this->locale);

        $page['heading'] = $facts['name'] ?: $page['heading'];
        $page['intro'] = $this->facts->paragraphs($room->getTranslation('description', $this->locale)) ?: $page['intro'];

        return $this->withSections($page, [
            $this->section(null, [], array_filter([
                $facts['price_label'] ? $this->item($label('price'), $this->facts->label('per_night', $this->locale, ['price' => $facts['price_label']])) : null,
                $facts['max_guests'] ? $this->item($label('guests_label'), (string) $facts['max_guests']) : null,
                $facts['bedrooms'] ? $this->item($label('bedrooms'), (string) $facts['bedrooms']) : null,
                $facts['bathrooms'] ? $this->item($label('bathrooms'), (string) $facts['bathrooms']) : null,
                $facts['square_meters'] ? $this->item($label('size'), $facts['square_meters'].' m²') : null,
                $facts['bed_type'] ? $this->item($label('bed'), $facts['bed_type']) : null,
            ])),
            $this->section($label('amenities'), [], array_map(fn (string $amenity) => $this->item($amenity), $facts['amenities'])),
            $this->section(null, [], [$this->item(
                (string) UiText::get('nav.book_now', $this->locale),
                text: null,
                url: route('booking.create', array_filter(['room' => $room->slug, 'locale' => $this->locale === Locales::fallback() ? null : $this->locale]))
            )]),
            $this->section($label('other_rooms'), [], collect($props['relatedRooms'] ?? [])
                ->map(fn ($related) => ($slug = data_get($related, 'slug'))
                    ? $this->item($this->text(data_get($related, 'name')), url: $this->seo->localeUrl(route('rooms.show', $slug), $this->locale))
                    : null)
                ->filter()
                ->all()),
        ]);
    }

    private function restaurant(array $page): array
    {
        $contact = $this->facts->contact($this->locale);

        return $this->withSections($page, [
            $this->hoursSection(['breakfast', 'kitchen']),
            $this->section($this->facts->label('reservations', $this->locale), [], array_map(
                fn (array $phone) => $this->item($phone['number'], url: $phone['href']),
                $contact['restaurant_phones']
            )),
        ]);
    }

    private function tennisRestaurant(array $page): array
    {
        return $this->withSections($page, [
            $this->section($this->ui('tennisRestaurant.intro_title'), [$this->ui('tennisRestaurant.intro_text')]),
            $this->section($this->ui('tennisRestaurant.celebrate_title'), [$this->ui('tennisRestaurant.events_desc')], $this->uiItems([
                'tennisRestaurant.birthday_parties', 'tennisRestaurant.corporate_celebrations',
                'tennisRestaurant.family_gatherings', 'tennisRestaurant.private_events',
            ])),
        ]);
    }

    private function congress(array $page): array
    {
        return $this->withSections($page, [
            $this->section($this->ui('congress.world_class_facilities'), [$this->ui('congress.intro_text'), $this->ui('congress.hall_division_text')]),
            $this->section($this->ui('congress.room_setup_options'), [], $this->uiItems([
                'congress.cinema', 'congress.classroom', 'congress.u_style', 'congress.banquette', 'congress.reception',
            ])),
            $this->section($this->ui('congress.meeting_rooms'), [$this->ui('congress.meeting_rooms_text')]),
            $this->section($this->ui('congress.additional_equipment'), [], $this->uiItems([
                'congress.modern_av', 'congress.high_speed_wifi', 'congress.catering_available',
            ])),
        ]);
    }

    private function celebrations(array $page): array
    {
        return $this->withSections($page, [
            $this->section($this->ui('celebrations.leading_venue'), [$this->ui('celebrations.intro_text')]),
            $this->section($this->ui('celebrations.wedding_packages'), [], $this->uiItems([
                'celebrations.sparkling_wine', 'celebrations.flower_arrangements', 'celebrations.brides_cake',
                'celebrations.chair_covers', 'celebrations.candles',
            ])),
            $this->section($this->ui('celebrations.why_choose_us'), [], array_map(
                fn (string $key) => $this->item($this->ui("celebrations.{$key}"), $this->ui("celebrations.{$key}_desc")),
                ['elegant_spaces', 'expert_team', 'custom_packages']
            )),
        ]);
    }

    private function activities(array $page): array
    {
        $hours = $this->facts->hours($this->locale);

        return $this->withSections($page, [
            $this->section($this->ui('activities.courts_title'), [
                $this->ui('activities.courts_desc'), $this->ui('activities.courts_desc2'), $this->ui('activities.courts_desc3'),
            ], [
                ...array_map(fn (array $court) => $this->item($court['name']), $this->facts->courts($this->locale)),
                ...(isset($hours['sport_courts']) ? [$this->item($this->facts->label('hours', $this->locale), $hours['sport_courts']['value'])] : []),
            ]),
            $this->section($this->ui('activities.fitness_title'), [
                $this->ui('activities.fitness_desc'), $this->ui('activities.fitness_desc2'),
            ], isset($hours['fitness']) ? [$this->item($this->facts->label('hours', $this->locale), $hours['fitness']['value'])] : []),
            $this->section($this->ui('activities.spa_title'), [
                $this->ui('activities.spa_intro'), $this->ui('activities.hammam_desc'),
                $this->ui('activities.massages_desc'), $this->ui('activities.treatments_desc'),
            ], isset($hours['spa']) ? [$this->item($this->facts->label('hours', $this->locale), $hours['spa']['value'])] : []),
        ]);
    }

    private function newsIndex(array $page, array $props): array
    {
        $news = data_get($props, 'news.data', $props['news'] ?? []);

        return $this->withSections($page, [
            $this->section(null, [], collect(is_iterable($news) ? $news : [])->map(fn ($item) => $this->newsItem($item))->filter()->all()),
        ]);
    }

    private function article(array $page, array $props): array
    {
        $news = News::query()->find(data_get($props, 'news.id'));

        if (! $news) {
            return $page;
        }

        $paragraphs = $this->facts->paragraphs($news->getTranslation('content', $this->locale));
        $kept = [];
        $length = 0;

        foreach ($paragraphs as $paragraph) {
            if ($length > self::NEWS_LENGTH) {
                break;
            }

            $kept[] = $paragraph;
            $length += mb_strlen($paragraph);
        }

        $page['heading'] = $this->facts->clean($news->getTranslation('title', $this->locale)) ?: $page['heading'];
        $page['intro'] = array_values(array_filter([
            $news->published_at?->toDateString(),
            $this->facts->clean($news->getTranslation('excerpt', $this->locale)),
            ...$kept,
        ]));

        return $page;
    }

    private function cmsPage(array $page, array $props): array
    {
        $page['heading'] = $this->text(data_get($props, 'page.title')) ?: $page['heading'];
        $page['intro'] = $this->facts->paragraphs($this->raw(data_get($props, 'page.content'))) ?: $page['intro'];

        return $page;
    }

    // ------------------------------------------------------------------ building blocks

    private function roomsSection(?string $heading = null): ?array
    {
        return $this->section($heading ?? $this->facts->pageLabel('rooms', $this->locale), [], array_map(
            fn (array $room) => $this->item($room['name'], $room['summary'], $room['url']),
            $this->facts->rooms($this->locale)
        ));
    }

    /**
     * @param  array<int, string>  $keys  HotelFacts::hours() keys
     */
    private function hoursSection(array $keys): ?array
    {
        $hours = array_intersect_key($this->facts->hours($this->locale), array_flip($keys));

        return $this->section($this->facts->label('hours', $this->locale), [], array_map(
            fn (array $row) => $this->item($row['label'], $row['value']),
            array_values($hours)
        ));
    }

    private function contact(): array
    {
        $contact = $this->facts->contact($this->locale);

        return [
            'heading' => $this->ui('footer.contacts') ?: $this->facts->pageLabel('contacts', $this->locale),
            'name' => $contact['name'],
            'address' => $contact['address'],
            'phone' => $contact['phone'],
            'phone_href' => $contact['phone_href'],
            'phone_label' => $this->ui('contact.telephone'),
            'email_label' => $this->ui('contact.email'),
            'reception_hours' => $contact['reception_hours'],
            'emails' => array_values(array_unique(array_filter([$contact['email'], $contact['email_sales'], $contact['email_spa']]))),
            'map_url' => $contact['map_url'],
            'map_label' => $this->facts->label('map', $this->locale),
            'social' => array_values($contact['social']),
        ];
    }

    private function languages(array $seo): array
    {
        $urls = is_array($seo['alternateUrls'] ?? null) ? $seo['alternateUrls'] : [];

        return collect($urls)
            ->map(fn ($url, $code) => ['code' => (string) $code, 'label' => Locales::definitions()[$code]['native'] ?? (string) $code, 'url' => (string) $url])
            ->values()
            ->all();
    }

    /**
     * Page sections from the props, keyed by key, active ones only.
     */
    private function cmsSections(mixed $sections): array
    {
        return collect(is_iterable($sections) ? $sections : [])
            ->filter(fn ($section) => data_get($section, 'is_active', true))
            ->all();
    }

    /**
     * A CMS section with a title and HTML content.
     */
    private function cmsSection(mixed $section): ?array
    {
        if (! $section) {
            return null;
        }

        return $this->section($this->text(data_get($section, 'title')), $this->facts->paragraphs($this->raw(data_get($section, 'content'))));
    }

    /**
     * A CMS section whose `data` is a list of {title, description, link?}.
     */
    private function cmsListSection(mixed $section): ?array
    {
        if (! $section) {
            return null;
        }

        $items = collect(data_get($section, 'data') ?? [])
            ->filter(fn ($item) => is_array($item))
            ->map(fn (array $item) => $this->item(
                $this->text($item['title'] ?? null),
                $this->text($item['description'] ?? null),
                ! empty($item['link']) && is_string($item['link']) ? $this->seo->localeUrl(url($item['link']), $this->locale) : null
            ))
            ->filter()
            ->all();

        return $this->section($this->text(data_get($section, 'title')), $this->facts->paragraphs($this->raw(data_get($section, 'content'))), $items);
    }

    private function newsItem(mixed $news): ?array
    {
        $slug = data_get($news, 'slug');
        $title = $this->text(data_get($news, 'title'));

        if (! $slug || $title === '') {
            return null;
        }

        $date = data_get($news, 'published_at');

        return $this->item(
            $title,
            implode(' – ', array_filter([$date ? Str::substr((string) $date, 0, 10) : null, Str::limit($this->text(data_get($news, 'excerpt')), 160)])),
            $this->seo->localeUrl(route('news.show', $slug), $this->locale)
        );
    }

    /**
     * A section, or null when it has nothing to show (so empty headings are never rendered).
     */
    private function section(?string $heading, array $paragraphs = [], array $items = []): ?array
    {
        $paragraphs = array_values(array_filter(array_map(fn ($text) => $this->text($text), $paragraphs)));
        $items = array_values(array_filter($items));

        if (! $paragraphs && ! $items) {
            return null;
        }

        return ['heading' => $this->text($heading) ?: null, 'paragraphs' => $paragraphs, 'items' => $items];
    }

    private function item(?string $label, ?string $text = null, ?string $url = null): ?array
    {
        $label = $this->text($label);

        return $label === '' ? null : ['label' => $label, 'text' => $this->text($text) ?: null, 'url' => $url ?: null];
    }

    private function withSections(array $page, array $sections): array
    {
        $page['sections'] = array_values(array_filter([...$page['sections'], ...$sections]));

        return $page;
    }

    private function ui(string $key): string
    {
        return $this->text(UiText::get($key, $this->locale));
    }

    private function uiItems(array $keys): array
    {
        return array_map(fn (string $key) => $this->item($this->ui($key)), $keys);
    }

    /**
     * A prop value as a string in the current language (translation maps are resolved).
     */
    private function raw(mixed $value): string
    {
        $value = Locales::decode($value);

        if (is_array($value) && Locales::isMap($value)) {
            $value = Locales::resolve($value, $this->locale);
        }

        return is_scalar($value) ? (string) $value : '';
    }

    private function text(mixed $value): string
    {
        return $this->facts->clean($this->raw($value));
    }
}
