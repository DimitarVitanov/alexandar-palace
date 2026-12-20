<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\Locales;
use App\Support\PublicAsset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Site-wide settings (Admin -> Settings) with code-level defaults.
 *
 * Usage:
 *   app(SiteSettings::class)->get('phone');              // resolved for current locale
 *   app(SiteSettings::class)->publicPayload();           // small array for the public layout
 *   SiteSettings::definitions();                         // key => metadata + default
 *
 * Values come from the `settings` table; when a key is missing (e.g. seeder not
 * run yet) the default from definitions() is used, so the public site never
 * falls back to demo data. The cache is flushed automatically whenever a
 * Setting model is saved or deleted.
 */
class SiteSettings
{
    public const CACHE_KEY = 'site_settings.values';

    public const PUBLIC_CACHE_PREFIX = 'site_settings.public.v2.';

    /**
     * Settings groups in display order.
     *
     * @return array<string, array{label: string, icon: string, description: string}>
     */
    public static function groups(): array
    {
        return [
            'general' => ['label' => 'Branding', 'icon' => 'bi-stars', 'description' => 'Site name, tagline and logos.'],
            'contact' => ['label' => 'Contact details', 'icon' => 'bi-telephone', 'description' => 'Phones, e-mails, address and map shown on the website.'],
            'hours' => ['label' => 'Opening hours', 'icon' => 'bi-clock', 'description' => 'Opening hours per facility (shown on the public pages).'],
            'social' => ['label' => 'Social media', 'icon' => 'bi-share', 'description' => 'Links to the hotel social profiles. Leave empty to hide.'],
            'seo' => ['label' => 'SEO defaults', 'icon' => 'bi-search', 'description' => 'Fallback meta tags & share image. Per-page SEO lives in the SEO section.'],
            'hotel' => ['label' => 'Hotel info', 'icon' => 'bi-building', 'description' => 'Used in structured data (schema.org) and booking texts.'],
            'analytics' => ['label' => 'Analytics', 'icon' => 'bi-graph-up', 'description' => 'Tracking IDs. Leave empty to disable.'],
            'notifications' => ['label' => 'Notifications', 'icon' => 'bi-bell', 'description' => 'Who receives e-mails about inquiries (internal, never shown publicly).'],
        ];
    }

    /**
     * Known settings: metadata + default value.
     *
     * type: text | textarea | email | url | tel | number | time | image | boolean | select
     *       | translatable | translatable_textarea   ("bilingual" = legacy alias of translatable)
     *
     * @return array<string, array{group: string, type: string, label: string, default: mixed, description?: string, options?: array}>
     */
    public static function definitions(): array
    {
        $all = fn (string $value) => array_fill_keys(Locales::all(), $value);

        return [
            // Branding
            'site_name' => ['group' => 'general', 'type' => 'translatable', 'label' => 'Site name', 'default' => ['en' => 'Alexandar Palace', 'mk' => 'Александар Палас']],
            'site_description' => ['group' => 'general', 'type' => 'translatable', 'label' => 'Tagline', 'default' => ['en' => 'Luxury Hotel & Spa Experience', 'mk' => 'Луксузен хотел и спа искуство']],
            'logo' => ['group' => 'general', 'type' => 'image', 'label' => 'Logo', 'default' => 'img/logo.png', 'description' => 'Header logo (transparent header).'],
            'logo_sticky' => ['group' => 'general', 'type' => 'image', 'label' => 'Sticky header logo', 'default' => 'img/logo_sticky.png', 'description' => 'Logo shown when the header becomes sticky (white background).'],

            // Contact
            'phone' => ['group' => 'contact', 'type' => 'tel', 'label' => 'Main phone (reception)', 'default' => '+389 (2) 3092 392'],
            'reception_hours' => ['group' => 'contact', 'type' => 'translatable', 'label' => 'Reception availability', 'default' => [
                'en' => 'Monday to Sunday 24/7',
                'mk' => 'Понеделник до Недела 24/7',
                'sr' => 'Ponedeljak do Nedelje 24/7',
                'tr' => 'Pazartesi\'den Pazar\'a 24/7',
                'sq' => 'E Hënë deri e Diel 24/7',
            ]],
            'restaurant_phone_1' => ['group' => 'contact', 'type' => 'tel', 'label' => 'Restaurant reservations phone 1', 'default' => '+389 2 3092-156'],
            'restaurant_phone_2' => ['group' => 'contact', 'type' => 'tel', 'label' => 'Restaurant reservations phone 2', 'default' => '+389 2 3092-167'],
            'email' => ['group' => 'contact', 'type' => 'email', 'label' => 'Main e-mail (info)', 'default' => 'info@aleksandarpalace.com.mk'],
            'email_sales' => ['group' => 'contact', 'type' => 'email', 'label' => 'Sales e-mail', 'default' => 'sales@aleksandarpalace.com.mk'],
            'email_spa' => ['group' => 'contact', 'type' => 'email', 'label' => 'Spa e-mail', 'default' => 'spa@aleksandarpalace.com.mk'],
            'address' => ['group' => 'contact', 'type' => 'translatable', 'label' => 'Address', 'default' => [
                'en' => 'Blvd. 8th September No. 15, Skopje, Macedonia',
                'mk' => 'бул. 8-ми Септември бр. 15, Скопје, Македонија',
            ], 'description' => 'Text before the first comma is shown as the street line.'],
            'city' => ['group' => 'contact', 'type' => 'text', 'label' => 'City', 'default' => 'Skopje'],
            'postal_code' => ['group' => 'contact', 'type' => 'text', 'label' => 'Postal code', 'default' => '1000'],
            'country' => ['group' => 'contact', 'type' => 'text', 'label' => 'Country code', 'default' => 'MK'],
            'latitude' => ['group' => 'contact', 'type' => 'text', 'label' => 'Latitude', 'default' => '42.0108086'],
            'longitude' => ['group' => 'contact', 'type' => 'text', 'label' => 'Longitude', 'default' => '21.4030225'],
            'map_embed_url' => ['group' => 'contact', 'type' => 'url', 'label' => 'Google Maps embed URL', 'default' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2964.2!2d21.4030225!3d42.0108086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x135415a9bddf1df9%3A0x89a59404b305283f!2sHotel%20Aleksandar%20Palace!5e0!3m2!1sen!2smk!4v1700000000000', 'description' => 'Google Maps -> Share -> Embed a map -> copy only the src="..." URL.'],
            'map_url' => ['group' => 'contact', 'type' => 'url', 'label' => 'Google Maps link (directions)', 'default' => 'https://www.google.com/maps/search/?api=1&query=Hotel%20Aleksandar%20Palace%20Skopje'],

            // Opening hours
            'hours_restaurant' => ['group' => 'hours', 'type' => 'text', 'label' => 'Main restaurant', 'default' => '07:00 – 23:00'],
            'hours_breakfast' => ['group' => 'hours', 'type' => 'text', 'label' => 'Breakfast', 'default' => '06:30 – 10:00'],
            'hours_kitchen_closes' => ['group' => 'hours', 'type' => 'text', 'label' => 'Kitchen open until', 'default' => '23:00'],
            'hours_tennis_restaurant' => ['group' => 'hours', 'type' => 'text', 'label' => 'Tennis restaurant', 'default' => '10:00 – 22:00'],
            'hours_spa_weekdays' => ['group' => 'hours', 'type' => 'text', 'label' => 'Spa (Monday – Friday)', 'default' => '06:00 – 22:00'],
            'hours_spa_weekends' => ['group' => 'hours', 'type' => 'text', 'label' => 'Spa (Saturday – Sunday)', 'default' => '09:00 – 20:00'],
            'hours_fitness_weekdays' => ['group' => 'hours', 'type' => 'text', 'label' => 'Fitness (Monday – Friday)', 'default' => '06:30 – 22:00'],
            'hours_fitness_weekends' => ['group' => 'hours', 'type' => 'text', 'label' => 'Fitness (Saturday – Sunday)', 'default' => '09:00 – 20:00'],
            'hours_sport_courts' => ['group' => 'hours', 'type' => 'text', 'label' => 'Sport courts (every day)', 'default' => '08:00 – 22:00'],

            // Social
            'facebook_url' => ['group' => 'social', 'type' => 'url', 'label' => 'Facebook URL', 'default' => 'https://www.facebook.com/hotelaleksandarpalace'],
            'instagram_url' => ['group' => 'social', 'type' => 'url', 'label' => 'Instagram URL', 'default' => 'https://www.instagram.com/hotelaleksandarpalace/'],
            'twitter_url' => ['group' => 'social', 'type' => 'url', 'label' => 'X / Twitter URL', 'default' => ''],
            'linkedin_url' => ['group' => 'social', 'type' => 'url', 'label' => 'LinkedIn URL', 'default' => ''],
            'youtube_url' => ['group' => 'social', 'type' => 'url', 'label' => 'YouTube URL', 'default' => ''],
            'tripadvisor_url' => ['group' => 'social', 'type' => 'url', 'label' => 'TripAdvisor URL', 'default' => ''],
            'whatsapp' => ['group' => 'social', 'type' => 'tel', 'label' => 'WhatsApp number', 'default' => ''],

            // SEO defaults
            'meta_title' => ['group' => 'seo', 'type' => 'translatable', 'label' => 'Default meta title', 'default' => ['en' => 'Alexandar Palace - Luxury Hotel & Spa in Skopje', 'mk' => 'Александар Палас - Луксузен хотел и спа во Скопје']],
            'meta_description' => ['group' => 'seo', 'type' => 'translatable_textarea', 'label' => 'Default meta description', 'default' => ['en' => 'Experience luxury at Alexandar Palace Hotel & Spa in Skopje, Macedonia. World-class amenities, elegant rooms, fine dining, and exceptional service await you.']],
            'default_meta_description' => ['group' => 'seo', 'type' => 'translatable_textarea', 'label' => 'Secondary meta description (fallback)', 'default' => ['en' => 'Luxury hotel experience in the heart of the city. Book your stay at Alexandar Palace today.']],
            'meta_keywords' => ['group' => 'seo', 'type' => 'translatable', 'label' => 'Default meta keywords', 'default' => ['en' => 'luxury hotel skopje, hotel macedonia, spa hotel, 5 star hotel skopje, accommodation skopje, hotel alexandar palace']],
            'og_image' => ['group' => 'seo', 'type' => 'image', 'label' => 'Default social share image (OG)', 'default' => 'img/hero_home_1.jpg', 'description' => 'Recommended 1200×630 px.'],
            'google_site_verification' => ['group' => 'seo', 'type' => 'text', 'label' => 'Google site verification code', 'default' => ''],
            'bing_site_verification' => ['group' => 'seo', 'type' => 'text', 'label' => 'Bing site verification code', 'default' => ''],

            // Hotel info
            'star_rating' => ['group' => 'hotel', 'type' => 'select', 'label' => 'Star rating', 'default' => '5', 'options' => ['1' => '1 ★', '2' => '2 ★', '3' => '3 ★', '4' => '4 ★', '5' => '5 ★']],
            'price_range' => ['group' => 'hotel', 'type' => 'select', 'label' => 'Price range', 'default' => '€€€', 'options' => ['€' => '€', '€€' => '€€', '€€€' => '€€€', '€€€€' => '€€€€']],
            'checkin_time' => ['group' => 'hotel', 'type' => 'time', 'label' => 'Check-in from', 'default' => '14:00'],
            'checkout_time' => ['group' => 'hotel', 'type' => 'time', 'label' => 'Check-out until', 'default' => '11:00'],
            'total_rooms' => ['group' => 'hotel', 'type' => 'number', 'label' => 'Total rooms', 'default' => '120'],
            'alternate_names' => ['group' => 'hotel', 'type' => 'textarea', 'label' => 'Other names of the hotel', 'default' => "Hotel Aleksandar Palace\nХотел Александар Палас\nAleksandar Palace\nAlexandar Palace\nAleksander Palace", 'description' => 'One per line: spellings guests and search engines use. Used in structured data (schema.org alternateName) and /llms.txt.'],

            // Analytics
            'google_analytics_id' => ['group' => 'analytics', 'type' => 'text', 'label' => 'Google Analytics ID', 'default' => ''],
            'google_tag_manager_id' => ['group' => 'analytics', 'type' => 'text', 'label' => 'Google Tag Manager ID', 'default' => ''],
            'facebook_pixel_id' => ['group' => 'analytics', 'type' => 'text', 'label' => 'Facebook Pixel ID', 'default' => ''],

            // Notifications (internal)
            'admin_notification_emails' => ['group' => 'notifications', 'type' => 'textarea', 'label' => 'Admin notification e-mails', 'default' => '', 'description' => 'Comma-separated list of e-mail addresses that receive notifications for new bookings and contact requests.'],
            'send_booking_notifications' => ['group' => 'notifications', 'type' => 'boolean', 'label' => 'Send booking notifications', 'default' => true],
            'send_contact_notifications' => ['group' => 'notifications', 'type' => 'boolean', 'label' => 'Send contact notifications', 'default' => true],
            'congress_contact_emails' => ['group' => 'notifications', 'type' => 'text', 'label' => 'Congress inquiry recipients', 'default' => '', 'description' => 'Comma-separated e-mails.'],
            'celebration_contact_emails' => ['group' => 'notifications', 'type' => 'text', 'label' => 'Celebration inquiry recipients', 'default' => '', 'description' => 'Comma-separated e-mails.'],
        ];
    }

    public static function isTranslatableType(?string $type): bool
    {
        return in_array($type, ['translatable', 'translatable_textarea', 'bilingual'], true);
    }

    /**
     * All raw values keyed by setting key (DB values over code defaults). Cached.
     *
     * @return array<string, mixed>
     */
    public function values(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::query()->get(['key', 'value'])
                    ->mapWithKeys(fn (Setting $setting) => [$setting->key => $setting->value])
                    ->all();
            } catch (Throwable) {
                return [];
            }
        });

        $defaults = array_map(fn (array $def) => $def['default'], static::definitions());

        return array_replace($defaults, $stored);
    }

    /**
     * Raw stored value (a locale map for translatable settings).
     */
    public function raw(string $key, mixed $default = null): mixed
    {
        return $this->values()[$key] ?? $default;
    }

    /**
     * Value resolved for a locale (translatable maps fall back to en).
     */
    public function get(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        $value = $this->raw($key);

        if (is_array($value) && Locales::isMap($value)) {
            $value = Locales::resolve($value, $locale ?? app()->getLocale());
        }

        if ($value === null || $value === '') {
            return $default;
        }

        return $value;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->raw($key);

        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Small, cached, public-safe payload for the public layout (header/footer/
     * contact blocks). Only keys meant to be shown publicly are included.
     *
     * Shape (see report / docs in this class):
     * [
     *   'site_name', 'tagline', 'logo', 'logo_sticky', 'default_og_image',
     *   'contact' => ['phone','phone_href','reception_hours','restaurant_phones'=>[['number','href']],
     *                 'email','email_sales','email_spa','address','address_lines'=>[],'city',
     *                 'postal_code','country','latitude','longitude','map_embed_url','map_url'],
     *   'social' => ['facebook' => url, 'instagram' => url, ...]   // only non-empty
     *   'hours' => ['restaurant','breakfast','kitchen_closes','tennis_restaurant','spa_weekdays',
     *               'spa_weekends','fitness_weekdays','fitness_weekends','sport_courts'],
     *   'hotel' => ['checkin_time','checkout_time','star_rating'],
     *   'verification' => ['google' => ?, 'bing' => ?],
     *   'analytics' => ['google_analytics_id' => ?, 'google_tag_manager_id' => ?, 'facebook_pixel_id' => ?],
     * ]
     */
    public function publicPayload(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        if (! Locales::isSupported($locale)) {
            $locale = Locales::fallback();
        }

        $payload = Cache::rememberForever(self::PUBLIC_CACHE_PREFIX.$locale, function () use ($locale) {
            $get = fn (string $key, mixed $default = null) => $this->get($key, $default, $locale);

            $address = (string) $get('address', '');
            $addressLines = $address === '' ? [] : array_map('trim', explode(',', $address, 2));

            $restaurantPhones = collect(['restaurant_phone_1', 'restaurant_phone_2'])
                ->map(fn (string $key) => $get($key))
                ->filter()
                ->map(fn (string $number) => ['number' => $number, 'href' => static::telHref($number)])
                ->values()
                ->all();

            $social = array_filter([
                'facebook' => $get('facebook_url'),
                'instagram' => $get('instagram_url'),
                'twitter' => $get('twitter_url'),
                'linkedin' => $get('linkedin_url'),
                'youtube' => $get('youtube_url'),
                'tripadvisor' => $get('tripadvisor_url'),
                'whatsapp' => $get('whatsapp') ? 'https://wa.me/'.preg_replace('/\D+/', '', (string) $get('whatsapp')) : null,
            ], fn ($url) => is_string($url) && $url !== '' && $url !== '#0');

            $phone = (string) $get('phone', '');

            return [
                'site_name' => $get('site_name', config('app.name')),
                'tagline' => $get('site_description', ''),
                // Stored paths; made absolute below, per request
                'logo' => $get('logo', 'img/logo.png'),
                'logo_sticky' => $get('logo_sticky', 'img/logo_sticky.png'),
                'default_og_image' => $get('og_image', 'img/hero_home_1.jpg'),
                'contact' => [
                    'phone' => $phone,
                    'phone_href' => static::telHref($phone),
                    'reception_hours' => $get('reception_hours', ''),
                    'restaurant_phones' => $restaurantPhones,
                    'email' => $get('email', ''),
                    'email_sales' => $get('email_sales', ''),
                    'email_spa' => $get('email_spa', ''),
                    'address' => $address,
                    'address_lines' => $addressLines,
                    'city' => $get('city', ''),
                    'postal_code' => $get('postal_code', ''),
                    'country' => $get('country', ''),
                    'latitude' => $get('latitude', ''),
                    'longitude' => $get('longitude', ''),
                    'map_embed_url' => $get('map_embed_url', ''),
                    'map_url' => $get('map_url', ''),
                ],
                'social' => $social,
                'hours' => [
                    'restaurant' => $get('hours_restaurant', ''),
                    'breakfast' => $get('hours_breakfast', ''),
                    'kitchen_closes' => $get('hours_kitchen_closes', ''),
                    'tennis_restaurant' => $get('hours_tennis_restaurant', ''),
                    'spa_weekdays' => $get('hours_spa_weekdays', ''),
                    'spa_weekends' => $get('hours_spa_weekends', ''),
                    'fitness_weekdays' => $get('hours_fitness_weekdays', ''),
                    'fitness_weekends' => $get('hours_fitness_weekends', ''),
                    'sport_courts' => $get('hours_sport_courts', ''),
                ],
                'hotel' => [
                    'checkin_time' => $get('checkin_time', '14:00'),
                    'checkout_time' => $get('checkout_time', '11:00'),
                    'star_rating' => $get('star_rating', '5'),
                ],
                'verification' => [
                    'google' => $get('google_site_verification'),
                    'bing' => $get('bing_site_verification'),
                ],
                'analytics' => [
                    'google_analytics_id' => $get('google_analytics_id'),
                    'google_tag_manager_id' => $get('google_tag_manager_id'),
                    'facebook_pixel_id' => $get('facebook_pixel_id'),
                ],
            ];
        });

        // Absolute URLs are built for the current request: a cached one would keep the host
        // of whatever built the cache first (e.g. http://localhost from a console command)
        foreach (['logo', 'logo_sticky', 'default_og_image'] as $key) {
            $payload[$key] = PublicAsset::url($payload[$key]);
        }

        return $payload;
    }

    /**
     * "+389 (2) 3092 392" -> "tel:+38923092392"
     */
    public static function telHref(?string $number): string
    {
        $number = trim((string) $number);

        if ($number === '') {
            return '';
        }

        $digits = preg_replace('/[^\d+]/', '', $number);

        return 'tel:'.$digits;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);

        foreach (Locales::all() as $locale) {
            Cache::forget(self::PUBLIC_CACHE_PREFIX.$locale);
        }
    }
}
