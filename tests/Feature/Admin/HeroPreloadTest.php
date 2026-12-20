<?php

namespace Tests\Feature\Admin;

use App\Models\Room;

/**
 * The hero image preloaded by app.blade.php (App\Support\HeroImage) is the one the page shows.
 */
class HeroPreloadTest extends AdminTestCase
{
    public function test_booking_preloads_the_room_chosen_in_the_url(): void
    {
        Room::factory()->create(['slug' => 'junior-suite', 'featured_image' => 'img/suites/junior/1.webp', 'is_active' => true]);

        $html = $this->get('/booking?room=junior-suite')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#<link rel="preload" as="image" fetchpriority="high" href="[^"]*suites/junior/1[^"]*"#', $html);

        $html = $this->get('/booking')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#<link rel="preload" as="image" fetchpriority="high" href="[^"]*about-us-modified[^"]*"#', $html);
    }
}
