<?php

namespace Tests\Feature\Reservations;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomPricing;
use Illuminate\Support\Facades\DB;

/**
 * Prices for specific dates (Admin -> Room prices): a night with its own price is charged
 * that price, every other night the room's standard rate.
 */
class RoomDatePricingTest extends ReservationTestCase
{
    private function price(Room $room, int $daysFromNow, float $price): RoomPricing
    {
        return RoomPricing::factory()->for($room)->on($this->date($daysFromNow), $price)->create();
    }

    public function test_a_stay_without_date_prices_costs_the_standard_rate(): void
    {
        $room = $this->room(['price_per_night' => 100]);

        $this->assertSame(300.0, $room->priceFor($this->date(5), $this->date(8)));
        $this->assertSame(600.0, $room->priceFor($this->date(5), $this->date(8), 2));
    }

    public function test_nights_with_their_own_price_are_charged_that_price(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 6, 150);
        $this->price($room, 7, 180.50);

        $this->assertSame([
            $this->date(5) => 100.0,
            $this->date(6) => 150.0,
            $this->date(7) => 180.5,
        ], $room->nightlyRates($this->date(5), $this->date(8)));

        $this->assertSame(430.5, $room->priceFor($this->date(5), $this->date(8)));
        $this->assertSame(861.0, $room->priceFor($this->date(5), $this->date(8), 2));
    }

    public function test_the_check_out_day_is_not_charged(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 8, 999);

        $this->assertSame(300.0, $room->priceFor($this->date(5), $this->date(8)));
        $this->assertSame(999.0, $room->priceFor($this->date(8), $this->date(9)));
    }

    public function test_a_date_price_replaces_the_discounted_price_and_other_nights_keep_the_discount(): void
    {
        $room = $this->room(['price_per_night' => 100, 'discounted_price' => 80]);
        $this->price($room, 5, 120);

        $this->assertSame(200.0, $room->priceFor($this->date(5), $this->date(7))); // 120 + 80
    }

    public function test_a_date_price_may_be_lower_than_the_standard_rate(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 5, 60);

        $this->assertSame(60.0, $room->priceFor($this->date(5), $this->date(6)));
    }

    public function test_prices_of_one_room_type_do_not_affect_another(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $other = $this->room(['price_per_night' => 100]);
        $this->price($other, 5, 500);

        $this->assertSame(100.0, $room->priceFor($this->date(5), $this->date(6)));
    }

    public function test_dates_are_stored_as_plain_dates(): void
    {
        $room = $this->room();
        $this->price($room, 5, 150);

        $this->assertSame($this->date(5), DB::table('room_pricing')->value('date'));
    }

    public function test_a_public_booking_is_charged_the_date_prices(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 6, 150);

        $this->post('/bookings', $this->bookingPayload($room, [
            'rooms_count' => 2,
            'adults' => 2,
            'check_in' => $this->date(5),
            'check_out' => $this->date(8),
        ]))->assertSessionHasNoErrors();

        $this->assertEquals((100 + 150 + 100) * 2, (float) Booking::sole()->total_price);
    }

    public function test_the_availability_check_returns_the_price_of_the_stay(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 6, 150);

        $this->getJson("/api/rooms/{$room->id}/availability?check_in={$this->date(5)}&check_out={$this->date(8)}&rooms_count=2")
            ->assertOk()
            ->assertJson([
                'available' => true,
                'nights' => 3,
                'total_price' => 700,
                'rate_min' => 100,
                'rate_max' => 150,
                'nightly_rates' => [
                    ['date' => $this->date(5), 'price' => 100],
                    ['date' => $this->date(6), 'price' => 150],
                    ['date' => $this->date(7), 'price' => 100],
                ],
            ]);
    }

    public function test_an_admin_booking_without_a_typed_price_is_charged_the_date_prices(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 5, 250);

        $this->actingAs($this->admin())->post('/admin/bookings', [
            'room_id' => $room->id,
            'rooms_count' => 1,
            'name' => 'Ana',
            'last_name' => 'Petrova',
            'email' => 'ana@example.com',
            'check_in' => $this->date(5),
            'check_out' => $this->date(7),
            'adults' => 1,
            'total_price' => null,
        ])->assertSessionHasNoErrors();

        $this->assertEquals(350, (float) Booking::sole()->total_price);
    }

    public function test_moving_a_booking_to_other_dates_recalculates_with_the_date_prices(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->price($room, 20, 300);
        $booking = Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->create(['total_price' => 200]);

        $this->actingAs($this->admin())->put("/admin/bookings/{$booking->id}", [
            'check_in' => $this->date(20),
            'check_out' => $this->date(22),
        ])->assertSessionHasNoErrors();

        $this->assertEquals(400, (float) $booking->fresh()->total_price);
    }

    public function test_changing_a_price_later_does_not_change_existing_bookings(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $this->post('/bookings', $this->bookingPayload($room))->assertSessionHasNoErrors();

        $this->price($room, 5, 400);

        $this->assertEquals(200, (float) Booking::sole()->total_price);
    }

    public function test_the_admin_quote_includes_date_prices_and_answers_for_inactive_rooms(): void
    {
        $room = $this->room(['price_per_night' => 100, 'is_active' => false]);
        $this->price($room, 6, 150);

        $this->actingAs($this->admin())
            ->getJson("/admin/bookings/quote/{$room->id}?check_in={$this->date(5)}&check_out={$this->date(8)}&rooms_count=2")
            ->assertOk()
            ->assertJson(['nights' => 3, 'rooms_count' => 2, 'total_price' => 700]);
    }

    public function test_the_admin_quote_is_not_public(): void
    {
        $room = $this->room();

        // Guests are sent to the login page and get no price
        $this->get("/admin/bookings/quote/{$room->id}?check_in={$this->date(5)}&check_out={$this->date(8)}")
            ->assertRedirect();
    }
}
