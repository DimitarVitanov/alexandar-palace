<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * The large hero image (the Largest Contentful Paint element) of each public
 * page. The root template preloads it from <head> so it downloads in parallel
 * with the JavaScript, and passes the same src/srcset to Vue as the `lcp` prop.
 * Keep the defaults in sync with the hero <img> in each page component.
 */
class HeroImage
{
    private const SIZES = '100vw';

    public static function forPage(string $component, array $props): ?array
    {
        // A redesign's own hero photo for this page (config/designs.php)
        $designed = config('designs.designs.'.Design::current().'.heroes.'.$component);
        if ($designed) {
            return ResponsiveImages::attributes($designed, self::SIZES);
        }

        $path = match ($component) {
            'Home' => 'img/hero-video-poster.webp',
            'About' => Arr::get($props, 'sections.hero.image') ?: 'img/about-us-modified.webp',
            'Rooms/Index' => Arr::get($props, 'featuredImage') ?: 'img/contact_hero.webp',
            'Rooms/Show' => Arr::get($props, 'room.featured_image'),
            'Restaurant' => 'img/restaurant/restaurant_hero.webp',
            'TennisRestaurant' => 'img/tennis-restaurant/tennis-court-banner.webp',
            'Congress' => 'img/congress/kongres-sala-banner.webp',
            'Celebrations' => 'img/celebrations/celebrations-banner.webp',
            'Contact' => 'img/about-us-modified.webp',
            'Gallery', 'News/Index', 'Page' => 'img/contact_hero.webp',
            'News/Show' => Arr::get($props, 'news.featured_image'),
            'Booking' => self::bookingImage($props),
            'Amenities' => 'img/spa/DSC_4700-scaled.webp',
            // Split hero: two photos side by side on desktop, stacked on phones
            'Activities' => ['img/activities/teniszaweb.webp', '(max-width: 768px) 100vw, 50vw'],
            default => null,
        };

        [$path, $sizes] = is_array($path) ? $path : [$path, self::SIZES];

        return ResponsiveImages::attributes($path, $sizes);
    }

    private static function bookingImage(array $props): string
    {
        // BookingController resolves ?room=<slug> to selectedRoomId
        $roomId = (int) Arr::get($props, 'selectedRoomId');
        $room = collect(Arr::get($props, 'rooms', []))->first(fn ($room) => (int) Arr::get($room, 'id') === $roomId);

        return Arr::get($room, 'featured_image') ?: 'img/about-us-modified.webp';
    }
}
