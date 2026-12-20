<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Page;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * schema.org JSON-LD: one Hotel entity built only from the data (settings, rooms,
 * pages), facilities, rooms with offers, breadcrumbs.
 */
class StructuredDataTest extends AdminTestCase
{
    /**
     * @return Collection<int, array> the JSON-LD objects of a page, keyed by position
     */
    private function schema(string $path): Collection
    {
        $html = $this->get($path)->assertOk()->getContent();
        $this->assertSame(1, preg_match('#<script data-inertia="ssr" type="application/ld\+json">(.*?)</script>#s', $html, $match));

        $json = json_decode($match[1], true);
        $this->assertIsArray($json);

        return collect($json);
    }

    private function hotelId(): string
    {
        return rtrim(url('/'), '/').'/#hotel';
    }

    private function rooms(): void
    {
        Room::factory()->create(['slug' => 'single', 'price_per_night' => 90, 'square_meters' => 22, 'max_guests' => 1,
            'bed_type' => 'Single', 'amenities' => ['wifi', 'mini-bar'], 'sort_order' => 1]);
        Room::factory()->create(['slug' => 'suite', 'price_per_night' => 250, 'discounted_price' => null, 'square_meters' => 55,
            'max_guests' => 3, 'bed_type' => 'King', 'amenities' => ['wifi', 'pool', 'spa'], 'sort_order' => 2]);
    }

    public function test_home_has_website_and_a_hotel_built_from_the_data(): void
    {
        $this->rooms();
        Setting::create(['key' => 'checkin_time', 'value' => '15:00', 'type' => 'time', 'group' => 'hotel', 'label' => ['en' => 'Check-in']]);
        Setting::create(['key' => 'star_rating', 'value' => '', 'type' => 'select', 'group' => 'hotel', 'label' => ['en' => 'Stars']]);
        Page::create(['slug' => 'celebrations', 'title' => ['en' => 'Celebrations'], 'is_active' => false]);

        $schema = $this->schema('/');
        $website = $schema->firstWhere('@type', 'WebSite');
        $hotel = $schema->firstWhere('@type', 'Hotel');

        $this->assertSame(['WebSite', 'Hotel'], $schema->pluck('@type')->all());
        $this->assertSame(['@id' => $this->hotelId()], $website['publisher']);
        $this->assertSame($this->hotelId(), $hotel['@id']);
        $this->assertSame('Alexandar Palace', $hotel['name']);
        $this->assertContains('Хотел Александар Палас', $hotel['alternateName']);
        $this->assertContains('Aleksandar Palace', $hotel['alternateName']);
        $this->assertNotContains('Alexandar Palace', $hotel['alternateName']);
        $this->assertSame(['@type' => 'PostalAddress', 'streetAddress' => 'Blvd. 8th September No. 15', 'addressLocality' => 'Skopje', 'postalCode' => '1000', 'addressCountry' => 'MK'], $hotel['address']);
        $this->assertSame(42.0108086, $hotel['geo']['latitude']);
        $this->assertSame('15:00', $hotel['checkinTime']);
        $this->assertSame('11:00', $hotel['checkoutTime']);
        $this->assertSame('€90 - €250', $hotel['priceRange']);
        $this->assertArrayNotHasKey('starRating', $hotel); // emptied in the admin -> left out, not guessed
        $this->assertArrayNotHasKey('paymentAccepted', $hotel);
        $this->assertArrayNotHasKey('currenciesAccepted', $hotel);

        // Amenities = the hotel facilities listed on the rooms (no in-room minibar, no invented list)
        $this->assertSame(['Wi-Fi Internet', 'Swimming Pool', 'Spa Access'], array_column($hotel['amenityFeature'], 'name'));

        // Restaurants, venues, spa... of the pages that are public (celebrations is inactive)
        $places = collect($hotel['containsPlace']);
        $this->assertSame(['Restaurant', 'Restaurant', 'EventVenue', 'SportsActivityLocation', 'ExerciseGym', 'DaySpa'], $places->pluck('@type')->all());
        $restaurant = $places->first();
        $this->assertSame(url('/restaurant'), $restaurant['url']);
        $this->assertSame(['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '07:00', 'closes' => '23:00'], $restaurant['openingHoursSpecification'][0]);
        $this->assertSame(['Saturday', 'Sunday'], $places->firstWhere('@type', 'DaySpa')['openingHoursSpecification'][1]['dayOfWeek']);
        $this->assertContains('https://www.facebook.com/hotelaleksandarpalace', $hotel['sameAs']);
    }

    public function test_macedonian_home_uses_macedonian_names_and_links(): void
    {
        $hotel = $this->schema('/?locale=mk')->firstWhere('@type', 'Hotel');

        $this->assertSame('Александар Палас', $hotel['name']);
        $this->assertContains('Alexandar Palace', $hotel['alternateName']);
        $this->assertSame(url('/restaurant').'?locale=mk', $hotel['containsPlace'][0]['url']);
        $this->assertSame(url('/restaurant').'#restaurant', $hotel['containsPlace'][0]['@id']); // same entity in every language
    }

    public function test_room_page_has_breadcrumbs_a_hotel_room_and_its_offer(): void
    {
        $this->rooms();

        $schema = $this->schema('/rooms/suite?locale=mk');
        $this->assertSame(['BreadcrumbList', 'HotelRoom', 'Offer'], $schema->pluck('@type')->all());

        $crumbs = $schema[0]['itemListElement'];
        $this->assertSame([url('/').'/?locale=mk', url('/rooms').'?locale=mk', url('/rooms/suite').'?locale=mk'], array_column($crumbs, 'item'));

        $room = $schema[1];
        $this->assertSame(url('/rooms/suite').'#room', $room['@id']);
        $this->assertSame(['@type' => 'QuantitativeValue', 'value' => 55, 'unitCode' => 'MTK'], $room['floorSize']);
        $this->assertSame(3, $room['occupancy']['maxValue']);
        $this->assertSame('King', $room['bed']['typeOfBed']);
        $this->assertSame(['@id' => $this->hotelId()], $room['containedInPlace']);
        $this->assertArrayNotHasKey('offers', $room); // not a HotelRoom property
        $this->assertContains('Базен', array_column($room['amenityFeature'], 'name'));

        $offer = $schema[2];
        $this->assertSame(['@id' => $room['@id']], $offer['itemOffered']);
        $this->assertEquals(250, $offer['priceSpecification']['price']);
        $this->assertSame('EUR', $offer['priceSpecification']['priceCurrency']);
        $this->assertSame('DAY', $offer['priceSpecification']['unitCode']);
    }

    public function test_facility_contact_and_news_pages(): void
    {
        $restaurant = $this->schema('/restaurant');
        $this->assertSame(['BreadcrumbList', 'Restaurant'], $restaurant->pluck('@type')->all());
        $this->assertSame(['@id' => $this->hotelId()], $restaurant[1]['containedInPlace']);
        $this->assertSame('Skopje', $restaurant[1]['address']['addressLocality']);
        $this->assertSame('+389 2 3092-156', $restaurant[1]['telephone']);

        $this->assertSame(['BreadcrumbList', 'SportsActivityLocation', 'ExerciseGym', 'DaySpa'], $this->schema('/activities')->pluck('@type')->all());
        $this->assertSame(['BreadcrumbList', 'EventVenue'], $this->schema('/congress-center')->pluck('@type')->all());
        $this->assertSame(['Hotel', 'BreadcrumbList'], $this->schema('/contacts')->pluck('@type')->all());
        $this->assertSame(['BreadcrumbList'], $this->schema('/gallery')->pluck('@type')->all());

        News::factory()->create(['slug' => 'gala', 'title' => ['en' => 'Gala night'], 'published_at' => now()->subDay(), 'is_active' => true]);
        $news = $this->schema('/news/gala');
        $this->assertSame(['BreadcrumbList', 'Article'], $news->pluck('@type')->all());
        $this->assertSame('Gala night', $news[1]['headline']);
        $this->assertSame(url('/news/gala'), $news[1]['mainEntityOfPage']['@id']);
    }
}
