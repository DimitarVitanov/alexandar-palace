<?php

namespace App\Services;

use App\Models\CourtSetting;
use App\Models\News;
use App\Models\Room;
use App\Support\Locales;
use App\Support\SeoPages;
use App\Support\UiText;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Facts about the hotel for crawlers and AI assistants: the crawler-readable page
 * summaries (partials/crawler-content), /llms.txt and the schema.org data.
 *
 * Everything comes from the database (rooms, courts, news, pages), Admin -> Settings
 * and the CMS texts (Admin -> Translations); nothing is invented here. Get it with
 * app(SeoService::class)->facts().
 */
class HotelFacts
{
    /**
     * Room amenity codes (rooms.amenities) => label. Mirrors resources/js/Pages/Rooms/Show.vue.
     */
    public const AMENITIES = [
        'wifi' => ['en' => 'Wi-Fi Internet', 'mk' => 'Wi-Fi Интернет', 'sr' => 'Wi-Fi Internet', 'tr' => 'Wi-Fi İnternet', 'sq' => 'Internet Wi-Fi'],
        'lan' => ['en' => 'LAN Connection', 'mk' => 'LAN Конекција', 'sr' => 'LAN Konekcija', 'tr' => 'LAN Bağlantısı', 'sq' => 'Lidhje LAN'],
        'parking' => ['en' => 'Free Parking', 'mk' => 'Бесплатен Паркинг', 'sr' => 'Besplatan Parking', 'tr' => 'Ücretsiz Otopark', 'sq' => 'Parking Falas'],
        'smart-tv' => ['en' => 'Smart TV', 'mk' => 'Smart TV', 'sr' => 'Smart TV', 'tr' => 'Akıllı TV', 'sq' => 'TV Smart'],
        'mini-bar' => ['en' => 'Mini Bar', 'mk' => 'Мини Бар', 'sr' => 'Mini Bar', 'tr' => 'Mini Bar', 'sq' => 'Mini Bar'],
        'telephone' => ['en' => 'Telephone', 'mk' => 'Телефон', 'sr' => 'Telefon', 'tr' => 'Telefon', 'sq' => 'Telefon'],
        'spa' => ['en' => 'Spa Access', 'mk' => 'Пристап до Спа', 'sr' => 'Pristup Spa Centru', 'tr' => 'Spa Erişimi', 'sq' => 'Qasje në Spa'],
        'pool' => ['en' => 'Swimming Pool', 'mk' => 'Базен', 'sr' => 'Bazen', 'tr' => 'Yüzme Havuzu', 'sq' => 'Pishinë'],
        'laundry' => ['en' => 'Laundry Service', 'mk' => 'Перење', 'sr' => 'Usluga Pranja Veša', 'tr' => 'Çamaşır Hizmeti', 'sq' => 'Shërbim Larje Rrobash'],
        'fitness' => ['en' => 'Fitness Center', 'mk' => 'Фитнес Центар', 'sr' => 'Fitnes Centar', 'tr' => 'Fitness Merkezi', 'sq' => 'Qendër Fitnesi'],
        'turkish-bath' => ['en' => 'Turkish Bath', 'mk' => 'Турско Бањо', 'sr' => 'Tursko Kupatilo', 'tr' => 'Türk Hamamı', 'sq' => 'Banjë Turke'],
        'swedish-sauna' => ['en' => 'Swedish Sauna', 'mk' => 'Шведска Сауна', 'sr' => 'Švedska Sauna', 'tr' => 'İsveç Saunası', 'sq' => 'Saunë Suedeze'],
        'infrared-sauna' => ['en' => 'Infrared Sauna', 'mk' => 'Инфрацрвена Сауна', 'sr' => 'Infracrvena Sauna', 'tr' => 'Kızılötesi Sauna', 'sq' => 'Saunë Infra të Kuqe'],
        'steam-room' => ['en' => 'Steam Room', 'mk' => 'Парна Соба', 'sr' => 'Parno Kupatilo', 'tr' => 'Buhar Odası', 'sq' => 'Dhomë Avulli'],
        'massage' => ['en' => 'Massage Services', 'mk' => 'Масажа', 'sr' => 'Usluge Masaže', 'tr' => 'Masaj Hizmetleri', 'sq' => 'Shërbime Masazhi'],
        'dry-cleaning' => ['en' => 'Dry Cleaning', 'mk' => 'Хемиско Чистење', 'sr' => 'Hemijsko Čišćenje', 'tr' => 'Kuru Temizleme', 'sq' => 'Pastrim Kimik'],
        'jacuzzi' => ['en' => 'Jacuzzi', 'mk' => 'Џакузи', 'sr' => 'Džakuzi', 'tr' => 'Jakuzi', 'sq' => 'Jakuzi'],
        'vip-service' => ['en' => 'VIP Service', 'mk' => 'ВИП Услуга', 'sr' => 'VIP Usluga', 'tr' => 'VIP Hizmet', 'sq' => 'Shërbim VIP'],
        'airport-transfer' => ['en' => 'Airport Transfer', 'mk' => 'Аеродромски Трансфер', 'sr' => 'Transfer sa Aerodroma', 'tr' => 'Havalimanı Transferi', 'sq' => 'Transferi nga Aeroporti'],
        'private-dining' => ['en' => 'Private Dining', 'mk' => 'Приватна Трпезарија', 'sr' => 'Privatna Trpezarija', 'tr' => 'Özel Yemek', 'sq' => 'Darkim Privat'],
    ];

    /**
     * Room amenities that are in-room equipment or suite extras, not facilities of the hotel.
     */
    private const IN_ROOM_AMENITIES = ['lan', 'smart-tv', 'mini-bar', 'telephone', 'jacuzzi', 'vip-service', 'private-dining'];

    /**
     * Short labels of the summaries (the room ones match Rooms/Show.vue).
     */
    private const LABELS = [
        'guests' => ['en' => 'up to :n guests', 'mk' => 'до :n гости', 'sr' => 'do :n gostiju', 'tr' => 'en fazla :n misafir', 'sq' => 'deri në :n mysafirë'],
        'guest' => ['en' => '1 guest', 'mk' => '1 гостин', 'sr' => '1 gost', 'tr' => '1 misafir', 'sq' => '1 mysafir'],
        'from_night' => ['en' => 'from :price / night', 'mk' => 'од :price / ноќ', 'sr' => 'od :price / noć', 'tr' => 'gecelik :price\'dan itibaren', 'sq' => 'nga :price / natë'],
        'per_night' => ['en' => ':price / night', 'mk' => ':price / ноќ', 'sr' => ':price / noć', 'tr' => ':price / gece', 'sq' => ':price / natë'],
        'price' => ['en' => 'Price', 'mk' => 'Цена', 'sr' => 'Cena', 'tr' => 'Fiyat', 'sq' => 'Çmimi'],
        'guests_label' => ['en' => 'Guests', 'mk' => 'Гости', 'sr' => 'Gosti', 'tr' => 'Misafirler', 'sq' => 'Mysafirë'],
        'bedrooms' => ['en' => 'Bedrooms', 'mk' => 'Спални', 'sr' => 'Spavaće Sobe', 'tr' => 'Yatak Odası', 'sq' => 'Dhoma Gjumi'],
        'bathrooms' => ['en' => 'Bathrooms', 'mk' => 'Бањи', 'sr' => 'Kupatila', 'tr' => 'Banyo', 'sq' => 'Banjo'],
        'size' => ['en' => 'Size', 'mk' => 'Површина', 'sr' => 'Veličina', 'tr' => 'Boyut', 'sq' => 'Madhësia'],
        'bed' => ['en' => 'Bed', 'mk' => 'Кревет', 'sr' => 'Krevet', 'tr' => 'Yatak', 'sq' => 'Shtrat'],
        'amenities' => ['en' => 'Amenities', 'mk' => 'Удобности', 'sr' => 'Sadržaji', 'tr' => 'Olanaklar', 'sq' => 'Pajisje'],
        'hours' => ['en' => 'Opening hours', 'mk' => 'Работно време', 'sr' => 'Radno vreme', 'tr' => 'Çalışma saatleri', 'sq' => 'Orari'],
        'breakfast' => ['en' => 'Breakfast', 'mk' => 'Појадок', 'sr' => 'Doručak', 'tr' => 'Kahvaltı', 'sq' => 'Mëngjesi'],
        'kitchen' => ['en' => 'Kitchen open until', 'mk' => 'Кујната работи до', 'sr' => 'Kuhinja radi do', 'tr' => 'Mutfak açık', 'sq' => 'Kuzhina punon deri në'],
        'reservations' => ['en' => 'Reservations', 'mk' => 'Резервации', 'sr' => 'Rezervacije', 'tr' => 'Rezervasyonlar', 'sq' => 'Rezervime'],
        'reception' => ['en' => 'Reception', 'mk' => 'Рецепција', 'sr' => 'Recepcija', 'tr' => 'Resepsiyon', 'sq' => 'Recepsioni'],
        'sales' => ['en' => 'Sales', 'mk' => 'Продажба', 'sr' => 'Prodaja', 'tr' => 'Satış', 'sq' => 'Shitjet'],
        'map' => ['en' => 'Map and directions', 'mk' => 'Мапа и насоки', 'sr' => 'Mapa i uputstva', 'tr' => 'Harita ve yol tarifi', 'sq' => 'Harta dhe udhëzimet'],
        'check_in' => ['en' => 'Check-in from', 'mk' => 'Пријавување од', 'sr' => 'Prijava od', 'tr' => 'Giriş saati', 'sq' => 'Check-in nga'],
        'check_out' => ['en' => 'Check-out until', 'mk' => 'Одјавување до', 'sr' => 'Odjava do', 'tr' => 'Çıkış saati', 'sq' => 'Check-out deri në'],
        'languages' => ['en' => 'Languages', 'mk' => 'Јазици', 'sr' => 'Jezici', 'tr' => 'Diller', 'sq' => 'Gjuhët'],
        'other_rooms' => ['en' => 'Other rooms', 'mk' => 'Други соби', 'sr' => 'Druge sobe', 'tr' => 'Diğer odalar', 'sq' => 'Dhoma të tjera'],
    ];

    /**
     * Registered page => menu label (UI text), as in the site header.
     */
    private const NAV = [
        'home' => 'nav.home',
        'about' => 'nav.about',
        'rooms' => 'nav.rooms',
        'restaurant' => 'nav.restaurant',
        'tennis-restaurant' => 'nav.tennis_restaurant',
        'congress-center' => 'nav.congress',
        'celebrations' => 'nav.celebrations',
        'activities' => 'nav.activities',
        'gallery' => 'nav.gallery',
        'news' => 'nav.news',
        'contacts' => 'nav.contact',
        'booking' => 'nav.book_now',
    ];

    private const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    /** @var Collection<int, Room>|null */
    private ?Collection $rooms = null;

    public function __construct(private SeoService $seo, private SiteSettings $settings)
    {
    }

    public function label(string $key, string $locale, array $replace = []): string
    {
        $label = self::LABELS[$key][$locale] ?? self::LABELS[$key][Locales::fallback()] ?? $key;

        return strtr($label, collect($replace)->mapWithKeys(fn ($value, $name) => [":{$name}" => (string) $value])->all());
    }

    /**
     * The hotel's name in every language plus the other spellings from Admin -> Settings
     * (alternate_names), official English name first.
     *
     * @return array<int, string>
     */
    public function names(): array
    {
        $names = array_merge(
            array_values(Locales::normalize($this->settings->raw('site_name'))),
            preg_split('/\R/u', (string) $this->settings->get('alternate_names', '')) ?: []
        );

        return array_values(array_unique(array_filter(array_map('trim', $names))));
    }

    /**
     * Contact details shown on the site (SiteSettings::publicPayload()['contact'] + site name
     * and social links).
     */
    public function contact(string $locale): array
    {
        $payload = $this->settings->publicPayload($locale);

        return ['name' => (string) $payload['site_name'], 'social' => $payload['social']] + $payload['contact'];
    }

    /**
     * Opening hours from Admin -> Settings, keyed by facility; empty ones are left out.
     *
     * @return array<string, array{label: string, value: string}>
     */
    public function hours(string $locale): array
    {
        $get = fn (string $key) => trim((string) $this->settings->get($key, '', $locale));
        $week = fn (string $weekdays, string $weekends) => implode(', ', array_filter([
            $get($weekdays) !== '' ? UiText::get('activities.monday_friday', $locale).' '.$get($weekdays) : null,
            $get($weekends) !== '' ? UiText::get('activities.saturday_sunday', $locale).' '.$get($weekends) : null,
        ]));

        $hours = [
            'reception' => [$this->label('reception', $locale), $get('reception_hours')],
            'restaurant' => [UiText::get('nav.restaurant', $locale), $get('hours_restaurant')],
            'breakfast' => [$this->label('breakfast', $locale), $get('hours_breakfast')],
            'kitchen' => [$this->label('kitchen', $locale), $get('hours_kitchen_closes')],
            'tennis_restaurant' => [UiText::get('nav.tennis_restaurant', $locale), $get('hours_tennis_restaurant')],
            'spa' => [UiText::get('activities.spa', $locale), $week('hours_spa_weekdays', 'hours_spa_weekends')],
            'fitness' => [UiText::get('activities.fitness_title', $locale), $week('hours_fitness_weekdays', 'hours_fitness_weekends')],
            'sport_courts' => [UiText::get('activities.courts_title', $locale), $get('hours_sport_courts') !== '' ? UiText::get('activities.everyday', $locale).' '.$get('hours_sport_courts') : ''],
        ];

        return collect($hours)
            ->filter(fn (array $row) => $row[1] !== '')
            ->map(fn (array $row) => ['label' => (string) $row[0], 'value' => $row[1]])
            ->all();
    }

    /**
     * Public pages that may be indexed, in one language.
     *
     * @return array<string, array{label: string, title: string, description: string, url: string}>
     */
    public function pages(string $locale): array
    {
        $pages = [];

        foreach (array_keys($this->seo->indexablePages()) as $slug) {
            $meta = $this->seo->pageMeta($slug, $locale);

            $pages[$slug] = [
                'label' => $this->pageLabel($slug, $locale),
                'title' => $meta['title'],
                'description' => $meta['description'],
                'url' => $this->seo->localeUrl(SeoPages::url($slug), $locale),
            ];
        }

        return $pages;
    }

    /**
     * Short name of a registered page: its menu label, else the registry name.
     */
    public function pageLabel(string $slug, string $locale): string
    {
        $definition = SeoPages::get($slug) ?? [];

        return $this->clean((isset(self::NAV[$slug]) ? UiText::get(self::NAV[$slug], $locale) : null)
            ?? $definition['name'][$locale] ?? $definition['name'][Locales::fallback()] ?? $definition['label'] ?? $slug);
    }

    /**
     * @return Collection<int, Room>
     */
    public function roomModels(): Collection
    {
        return $this->rooms ??= Room::active()->orderBy('sort_order')->orderBy('id')->get();
    }

    /**
     * Active rooms in one language (name, link, size, guests, bed, nightly price, amenities).
     *
     * @return array<int, array<string, mixed>>
     */
    public function rooms(string $locale): array
    {
        return $this->roomModels()->map(fn (Room $room) => $this->room($room, $locale))->all();
    }

    public function room(Room $room, string $locale): array
    {
        $price = $room->effective_price_per_night;
        $guests = (int) $room->max_guests;

        $facts = [
            'size' => $room->square_meters ? $room->square_meters.' m²' : null,
            'guests' => $guests > 0 ? $this->label($guests === 1 ? 'guest' : 'guests', $locale, ['n' => $guests]) : null,
            'bed' => $room->bed_type ? Str::lower($this->label('bed', $locale)).': '.$room->bed_type : null,
            'price' => $price > 0 ? $this->label('from_night', $locale, ['price' => $this->money($price)]) : null,
        ];

        return [
            'id' => $room->id,
            'name' => $this->clean($room->getTranslation('name', $locale)),
            'url' => $this->seo->localeUrl(route('rooms.show', $room), $locale),
            'description' => $this->clean($room->getTranslation('short_description', $locale) ?: $room->getTranslation('description', $locale)),
            'square_meters' => $room->square_meters ? (int) $room->square_meters : null,
            'max_guests' => $guests ?: null,
            'bedrooms' => $room->bedrooms ? (int) $room->bedrooms : null,
            'bathrooms' => $room->bathrooms ? (int) $room->bathrooms : null,
            'bed_type' => $room->bed_type ?: null,
            'price' => $price > 0 ? $price : null,
            'price_label' => $price > 0 ? $this->money($price) : null,
            'amenities' => $this->amenityLabels(is_array($room->amenities) ? $room->amenities : [], $locale),
            'summary' => implode(', ', array_filter($facts)),
        ];
    }

    /**
     * @return array<int, string>
     */
    public function amenityLabels(array $codes, string $locale): array
    {
        return collect($codes)
            ->filter(fn ($code) => is_string($code) && $code !== '')
            ->map(fn (string $code) => self::AMENITIES[$code][$locale] ?? self::AMENITIES[$code][Locales::fallback()] ?? Str::headline($code))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * The hotel's facilities and services listed on the active rooms (Wi-Fi, parking, pool,
     * spa, sauna...), without in-room equipment.
     *
     * @return array<int, string>
     */
    public function hotelAmenities(string $locale): array
    {
        $codes = $this->roomModels()
            ->flatMap(fn (Room $room) => is_array($room->amenities) ? $room->amenities : [])
            ->reject(fn ($code) => in_array($code, self::IN_ROOM_AMENITIES, true))
            ->all();

        return $this->amenityLabels($codes, $locale);
    }

    /**
     * "€80 - €300" from the nightly room prices (null without priced rooms).
     */
    public function priceRange(): ?string
    {
        $prices = $this->roomModels()->map(fn (Room $room) => $room->effective_price_per_night)->filter(fn ($price) => $price > 0);

        if ($prices->isEmpty()) {
            return null;
        }

        return $prices->min() === $prices->max()
            ? $this->money($prices->min())
            : $this->money($prices->min()).' - '.$this->money($prices->max());
    }

    /**
     * Bookable sport courts (Admin -> Courts).
     *
     * @return array<int, array{type: string, name: string}>
     */
    public function courts(string $locale): array
    {
        return CourtSetting::active()->ordered()->get()->map(fn (CourtSetting $court) => [
            'type' => (string) $court->court_type,
            'name' => (string) (($court->name_translations[$locale] ?? null) ?: ($court->name_translations[Locales::fallback()] ?? null) ?: $court->display_name),
        ])->all();
    }

    /**
     * Latest published news in one language.
     *
     * @return array<int, array{title: string, url: string, date: ?string, excerpt: string}>
     */
    public function news(string $locale, int $limit = 5): array
    {
        return News::published()->active()->orderByDesc('published_at')->limit($limit)->get()->map(fn (News $news) => [
            'title' => $this->clean($news->getTranslation('title', $locale)),
            'url' => $this->seo->localeUrl(route('news.show', $news), $locale),
            'date' => $news->published_at?->toDateString(),
            'excerpt' => Str::limit($this->clean($news->getTranslation('excerpt', $locale) ?: $news->getTranslation('content', $locale)), 200),
        ])->all();
    }

    /**
     * The hotel's restaurants, venues, spa, gym and sport courts (only those whose page is
     * public), with opening hours from Admin -> Settings. Used for schema.org.
     *
     * @return array<int, array{key: string, type: string, page: string, id: string, url: string, name: string,
     *     description: string, telephone: ?string, hours: array<int, array{days: array<int, string>, opens: string, closes: string}>}>
     */
    public function facilities(string $locale): array
    {
        $public = $this->seo->indexablePages();
        $hours = fn (array $days, string $key) => ($range = self::timeRange($this->settings->get($key)))
            ? [['days' => $days, 'opens' => $range[0], 'closes' => $range[1]]]
            : [];
        $weekdays = array_slice(self::DAYS, 0, 5);
        $weekend = array_slice(self::DAYS, 5);

        $facilities = [
            ['restaurant', 'Restaurant', 'restaurant', 'restaurant.title', null, $hours(self::DAYS, 'hours_restaurant')],
            ['tennis-restaurant', 'Restaurant', 'tennis-restaurant', 'tennisRestaurant.page_title', null, $hours(self::DAYS, 'hours_tennis_restaurant')],
            ['congress', 'EventVenue', 'congress-center', 'congress.hero_title', null, []],
            ['celebrations', 'EventVenue', 'celebrations', 'celebrations.page_title', null, []],
            ['sport', 'SportsActivityLocation', 'activities', 'activities.courts_title', 'activities.courts_desc', $hours(self::DAYS, 'hours_sport_courts')],
            ['fitness', 'ExerciseGym', 'activities', 'activities.fitness_title', 'activities.fitness_desc', [...$hours($weekdays, 'hours_fitness_weekdays'), ...$hours($weekend, 'hours_fitness_weekends')]],
            ['spa', 'DaySpa', 'activities', 'activities.spa', 'activities.spa_intro', [...$hours($weekdays, 'hours_spa_weekdays'), ...$hours($weekend, 'hours_spa_weekends')]],
        ];

        $items = [];

        foreach ($facilities as [$key, $type, $page, $name, $description, $openingHours]) {
            if (! array_key_exists($page, $public)) {
                continue;
            }

            $meta = $this->seo->pageMeta($page, $locale);

            $items[] = [
                'key' => $key,
                'type' => $type,
                'page' => $page,
                'id' => SeoPages::url($page).'#'.$key,
                'url' => $this->seo->localeUrl(SeoPages::url($page), $locale),
                'name' => $this->clean(UiText::get($name, $locale) ?? $meta['title']),
                'description' => Str::limit($this->clean(($description ? UiText::get($description, $locale) : null) ?? $meta['description']), 300),
                'telephone' => $key === 'restaurant' ? ($this->settings->get('restaurant_phone_1') ?: null) : null,
                'hours' => $openingHours,
            ];
        }

        return $items;
    }

    /**
     * "07:00 – 23:00" => ['07:00', '23:00']; null for free text.
     */
    public static function timeRange(mixed $value): ?array
    {
        if (! is_string($value) || ! preg_match('/^\s*(\d{1,2}):(\d{2})\s*[-–—]\s*(\d{1,2}):(\d{2})\s*$/u', $value, $match)) {
            return null;
        }

        return [sprintf('%02d:%s', $match[1], $match[2]), sprintf('%02d:%s', $match[3], $match[4])];
    }

    public function money(float|int|string $amount): string
    {
        $amount = (float) $amount;

        return '€'.number_format($amount, fmod($amount, 1.0) === 0.0 ? 0 : 2, '.', ',');
    }

    /**
     * Plain text: tags removed (block ends become spaces), entities decoded, whitespace squished.
     */
    public function clean(mixed $value): string
    {
        $text = preg_replace('#<(br|/p|/li|/h\d|/div)\b[^>]*>#i', ' ', (string) $value);

        return Str::squish(html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * HTML (CMS content) => plain-text paragraphs.
     *
     * @return array<int, string>
     */
    public function paragraphs(mixed $html): array
    {
        $parts = preg_split('#</p>|<br\s*/?>\s*<br\s*/?>|\R{2,}#i', (string) $html) ?: [];

        return array_values(array_filter(array_map(fn ($part) => $this->clean($part), $parts), fn (string $text) => $text !== ''));
    }
}
