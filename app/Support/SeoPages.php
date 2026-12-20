<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Registry of the public (static) pages whose SEO is edited in Admin -> SEO.
 *
 * Each entry maps a `pages.slug` row to its public route and holds the default
 * meta values that were previously hard-coded in the public controllers. The
 * defaults are used:
 *   - by CmsDefaultsSeeder / SeoPagesSeeder to create the missing `pages` rows,
 *   - by SeoService::forPage() as the last fallback when a field is empty,
 *   - by SitemapService for <changefreq>/<priority>.
 *
 * Titles here never include the site name: app.js appends " - {site name}".
 */
class SeoPages
{
    /**
     * @return array<string, array{
     *     route: string, path: string, label: string, title: array<string, string>,
     *     name: array<string, string>, description: array<string, string>,
     *     keywords: array<string, string>, image: ?string, noindex: bool,
     *     sitemap: bool, changefreq: string, priority: string
     * }>
     */
    public static function all(): array
    {
        return [
            'home' => [
                'route' => 'home',
                'path' => '/',
                'label' => 'Home',
                'name' => ['en' => 'Home', 'mk' => 'Дома'],
                'title' => ['en' => 'Alexandar Palace - Luxury Hotel & Spa in Skopje', 'mk' => 'Александар Палас - Луксузен хотел и спа во Скопје'],
                'description' => ['en' => 'Luxury hotel in Skopje with elegant rooms and suites, spa and indoor pool, à la carte restaurant, tennis courts and one of the largest congress centers in Macedonia.', 'mk' => 'Луксузен хотел во Скопје со елегантни соби и апартмани, спа и затворен базен, à la carte ресторан, тениски терени и еден од најголемите конгресни центри во Македонија.'],
                'keywords' => ['en' => 'luxury hotel, accommodation, spa, restaurant, skopje, macedonia'],
                'image' => 'img/hero_home_1.jpg',
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            'about' => [
                'route' => 'about',
                'path' => '/about',
                'label' => 'About',
                'name' => ['en' => 'About Us', 'mk' => 'За Нас'],
                'title' => ['en' => 'About Us', 'mk' => 'За нас'],
                'description' => ['en' => 'Discover Alexandar Palace in Skopje: our story, refined rooms and suites, wellness, dining and event spaces, and the hospitality our guests return for.', 'mk' => 'Запознајте го Александар Палас во Скопје: нашата приказна, рафинирани соби и апартмани, велнес, ресторани, простори за настани и гостопримство поради кое гостите се враќаат.'],
                'keywords' => ['en' => 'about, hotel, alexandar palace, history, facilities'],
                'image' => 'img/hero_home_1.jpg',
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            'rooms' => [
                'route' => 'rooms.index',
                'path' => '/rooms',
                'label' => 'Rooms & Suites',
                'name' => ['en' => 'Rooms', 'mk' => 'Соби'],
                'title' => ['en' => 'Rooms & Suites', 'mk' => 'Соби и апартмани'],
                'description' => ['en' => 'Discover our luxury rooms and suites at Alexandar Palace. Experience comfort and elegance with world-class amenities.', 'mk' => 'Откријте ги луксузните соби и апартмани во хотелот Александар Палас во Скопје – удобност, елеганција и врвни услуги за вашиот престој.'],
                'keywords' => ['en' => 'hotel rooms, luxury suites, accommodation, alexandar palace, skopje hotel'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            'restaurant' => [
                'route' => 'restaurant',
                'path' => '/restaurant',
                'label' => 'Restaurant (À La Carte)',
                'name' => ['en' => 'À LA CARTE', 'mk' => 'À LA CARTE'],
                'title' => ['en' => 'À La Carte Restaurant', 'mk' => 'À la carte ресторан'],
                'description' => ['en' => 'À la carte restaurant at Alexandar Palace in Skopje: traditional Macedonian flavours and contemporary cuisine. Breakfast from 06:30, kitchen open until 23:00.', 'mk' => 'À la carte ресторан во Александар Палас во Скопје: традиционални македонски вкусови и современа кујна. Појадок од 06:30, кујната работи до 23:00.'],
                'keywords' => ['en' => 'restaurant, dining, macedonian cuisine, alexandar palace'],
                'image' => 'img/restaurant/slides/slide_1.jpg',
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            'restaurant-menu' => [
                'route' => 'restaurant.menu',
                'path' => '/restaurant-menu',
                'label' => 'Menu of the Day',
                'name' => ['en' => 'Menu of the Day', 'mk' => 'Мени на денот'],
                'title' => ['en' => 'Menu of the Day', 'mk' => 'Мени на денот'],
                'description' => ['en' => 'Today\'s menu at the Alexandar Palace restaurant.', 'mk' => 'Денешното мени во ресторанот на хотелот Александар Палас во Скопје.'],
                'keywords' => ['en' => 'menu of the day, restaurant, alexandar palace'],
                'image' => null,
                // Not linked from the site yet (layout presented for approval).
                'noindex' => true,
                'sitemap' => false,
                'changefreq' => 'daily',
                'priority' => '0.5',
            ],
            'tennis-restaurant' => [
                'route' => 'tennis-restaurant',
                'path' => '/tennis-restaurant',
                'label' => 'Tennis Restaurant',
                'name' => ['en' => 'Tennis Restaurant', 'mk' => 'Тениски Ресторан'],
                'title' => ['en' => 'Tennis Court Restaurant', 'mk' => 'Ресторан кај тениските терени'],
                'description' => ['en' => 'Enjoy tasty food, great coffee and lovely service at our Tennis Court Restaurant.', 'mk' => 'Вкусна храна, одлично кафе и пријатна услуга во ресторанот кај тениските терени на хотелот Александар Палас во Скопје.'],
                'keywords' => ['en' => 'tennis restaurant, cafe, skopje, alexandar palace'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            'congress-center' => [
                'route' => 'congress',
                'path' => '/congress-center',
                'label' => 'Congress Center',
                'name' => ['en' => 'Congress Center', 'mk' => 'Конгресен Центар'],
                'title' => ['en' => 'Congress Center', 'mk' => 'Конгресен центар'],
                'description' => ['en' => 'Hotel Aleksandar Palace has established excellent reputation in the organization of business meetings, conferences and banquets. The congress center is one of the largest conference facilities in the country.', 'mk' => 'Хотел Александар Палас има одлична репутација во организирање деловни средби, конференции и банкети. Конгресниот центар е еден од најголемите во државата.'],
                'keywords' => ['en' => 'congress center, conference, business meetings, banquets, skopje'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            'celebrations' => [
                'route' => 'celebrations',
                'path' => '/celebrations',
                'label' => 'Celebrations',
                'name' => ['en' => 'Celebrations', 'mk' => 'Прослави'],
                'title' => ['en' => 'Celebrations & Banquet Hall', 'mk' => 'Свечености и банкет сала'],
                'description' => ['en' => 'Hotel Aleksandar Palace is a leading wedding celebrations venue with capacity up to 750 guests. Perfect for weddings, anniversaries, and special events.', 'mk' => 'Хотел Александар Палас е водечко место за свадби и прослави со капацитет до 750 гости – идеално за свадби, годишнини и посебни настани.'],
                'keywords' => ['en' => 'wedding venue, banquet hall, celebrations, events, skopje'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            'activities' => [
                'route' => 'activities',
                'path' => '/activities',
                'label' => 'Activities (Sport & SPA)',
                'name' => ['en' => 'Activities', 'mk' => 'Активности'],
                'title' => ['en' => 'Activities - Sport & SPA', 'mk' => 'Активности - спорт и спа'],
                'description' => ['en' => 'Tennis courts, basketball courts, football pitch, premium fitness center, and spa services at Aleksandar Palace.', 'mk' => 'Тениски терени, кошаркарски терени, фудбалско игралиште, премиум фитнес центар и спа услуги во хотелот Александар Палас во Скопје.'],
                'keywords' => ['en' => 'tennis courts, fitness, spa, sport, skopje hotel'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            'gallery' => [
                'route' => 'gallery',
                'path' => '/gallery',
                'label' => 'Gallery',
                'name' => ['en' => 'Gallery', 'mk' => 'Галерија'],
                'title' => ['en' => 'Gallery', 'mk' => 'Галерија'],
                'description' => ['en' => 'Explore our photo gallery and discover the beauty of Alexandar Palace. View our luxurious rooms, amenities, spa, restaurant, and stunning surroundings.', 'mk' => 'Разгледајте ја фото галеријата и откријте ја убавината на Александар Палас – луксузни соби, погодности, спа, ресторан и прекрасна околина.'],
                'keywords' => ['en' => 'hotel gallery, photos, alexandar palace, hotel images, luxury hotel photos'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ],
            'news' => [
                'route' => 'news.index',
                'path' => '/news',
                'label' => 'News & Events',
                'name' => ['en' => 'News & Events', 'mk' => 'Новости и Настани'],
                'title' => ['en' => 'News & Events', 'mk' => 'Новости и настани'],
                'description' => ['en' => 'Stay updated with the latest news, events, and happenings at Alexandar Palace. Discover special offers, seasonal events, and hotel updates.', 'mk' => 'Бидете во тек со најновите вести, настани и специјални понуди од хотелот Александар Палас во Скопје.'],
                'keywords' => ['en' => 'hotel news, events, alexandar palace, special offers, hotel updates'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            'contacts' => [
                'route' => 'contacts',
                'path' => '/contacts',
                'label' => 'Contacts',
                'name' => ['en' => 'Contacts', 'mk' => 'Контакт'],
                'title' => ['en' => 'Contact Us', 'mk' => 'Контакт'],
                'description' => ['en' => 'Contact Alexandar Palace in Skopje for reservations, events and spa. Call +389 2 3092 392 or email info@aleksandarpalace.com.mk.', 'mk' => 'Контактирајте го Александар Палас во Скопје за резервации, настани и спа. Јавете се на +389 2 3092 392 или пишете на info@aleksandarpalace.com.mk.'],
                'keywords' => ['en' => 'contact hotel, reservations, alexandar palace, hotel inquiry, book hotel'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            'booking' => [
                'route' => 'booking.create',
                'path' => '/booking',
                'label' => 'Booking (reservation request)',
                'name' => ['en' => 'Booking', 'mk' => 'Резервација'],
                'title' => ['en' => 'Request a Reservation', 'mk' => 'Барање за резервација'],
                'description' => ['en' => 'Request your stay at Alexandar Palace Hotel. Book your luxury accommodation in Skopje, Macedonia.', 'mk' => 'Испратете барање за престој во хотелот Александар Палас – луксузно сместување во Скопје, Македонија.'],
                'keywords' => ['en' => 'hotel reservation, book hotel, Alexandar Palace, Skopje accommodation'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            'amenities' => [
                'route' => 'amenities',
                'path' => '/amenities',
                'label' => 'Amenities',
                'name' => ['en' => 'Amenities', 'mk' => 'Содржини'],
                'title' => ['en' => 'Hotel Amenities', 'mk' => 'Хотелски погодности'],
                'description' => ['en' => 'Discover all the luxury amenities and services at Alexandar Palace Hotel - SPA, fitness, restaurants, conference facilities and more.', 'mk' => 'Откријте ги сите луксузни погодности и услуги во хотелот Александар Палас – спа, фитнес, ресторани, конгресни сали и многу повеќе.'],
                'keywords' => ['en' => 'hotel amenities, spa, fitness, restaurants, conference, skopje'],
                'image' => null,
                'noindex' => false,
                'sitemap' => true,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
        ];
    }

    public static function slugs(): array
    {
        return array_keys(static::all());
    }

    public static function has(string $slug): bool
    {
        return array_key_exists($slug, static::all());
    }

    public static function get(string $slug): ?array
    {
        return static::all()[$slug] ?? null;
    }

    /**
     * Absolute public URL of a registered page (route() when it exists, else the path).
     */
    public static function url(string $slug): ?string
    {
        $page = static::get($slug);

        if (! $page) {
            return null;
        }

        return Route::has($page['route']) ? route($page['route']) : url($page['path']);
    }
}
