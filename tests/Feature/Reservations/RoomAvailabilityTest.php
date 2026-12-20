<?php

namespace Tests\Feature\Reservations;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomBlockedDate;
use App\Models\RoomInventory;

class RoomAvailabilityTest extends ReservationTestCase
{
    public function test_quantity_is_the_base_capacity_not_total_units(): void
    {
        $room = Room::factory()->create(['quantity' => 7, 'total_units' => 15]);

        $this->assertSame(7, $room->base_capacity);
        $this->assertSame(7, $room->getAvailableUnits($this->date(1), $this->date(3)));
    }

    public function test_total_units_is_only_used_when_quantity_is_missing(): void
    {
        $room = Room::factory()->create(['quantity' => 3, 'total_units' => 9]);
        $partial = Room::query()->select(['id', 'total_units'])->find($room->id);

        $this->assertSame(9, $partial->base_capacity);
    }

    public function test_bookings_reduce_capacity_and_cancelled_ones_are_not_counted(): void
    {
        $room = $this->room(quantity: 3);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7), 2)->create();
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->cancelled()->create();
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->status(Booking::STATUS_NO_SHOW)->create();

        $this->assertSame(1, $room->getAvailableUnits($this->date(5), $this->date(7)));
        $this->assertTrue($room->isAvailable($this->date(5), $this->date(7), 1));
        $this->assertFalse($room->isAvailable($this->date(5), $this->date(7), 2));
    }

    public function test_back_to_back_stays_do_not_overlap(): void
    {
        $room = $this->room(quantity: 1);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->confirmed()->create();

        // Check-in on the previous guest's check-out day is fine
        $this->assertSame(1, $room->getAvailableUnits($this->date(7), $this->date(9)));
        // Leaving on the next guest's arrival day is fine
        $this->assertSame(1, $room->getAvailableUnits($this->date(3), $this->date(5)));
        // Any shared night is not
        $this->assertSame(0, $room->getAvailableUnits($this->date(6), $this->date(8)));
    }

    public function test_the_tightest_night_decides_availability(): void
    {
        $room = $this->room(quantity: 2);
        Booking::factory()->for($room)->stay($this->date(6), $this->date(7), 2)->create();

        $this->assertSame(0, $room->getAvailableUnits($this->date(5), $this->date(8)));
        $this->assertSame(2, $room->getAvailableUnits($this->date(7), $this->date(8)));
    }

    public function test_blocked_units_reduce_capacity_and_null_units_block_the_whole_type(): void
    {
        $room = $this->room(quantity: 4);
        RoomBlockedDate::factory()->for($room)->create(['blocked_date' => $this->date(5), 'blocked_units' => 3]);
        RoomBlockedDate::factory()->for($room)->create(['blocked_date' => $this->date(10), 'blocked_units' => null]);

        $this->assertSame(1, $room->getAvailableUnits($this->date(5), $this->date(6)));
        $this->assertSame(0, $room->getAvailableUnits($this->date(9), $this->date(11)));
        $this->assertSame(4, $room->getAvailableUnits($this->date(6), $this->date(10)));
    }

    public function test_a_hotel_wide_blocked_date_applies_to_every_room_type(): void
    {
        $room = $this->room(quantity: 4);
        RoomBlockedDate::factory()->create(['room_id' => null, 'blocked_date' => $this->date(5), 'blocked_units' => null]);

        $this->assertSame(0, $room->getAvailableUnits($this->date(4), $this->date(6)));
    }

    public function test_dates_outside_every_inventory_period_use_the_base_quantity(): void
    {
        // Regression: once a period existed, every other date used to get capacity 0.
        $room = $this->room(quantity: 4);
        RoomInventory::factory()->for($room)->period($this->date(10), $this->date(20), 9)->create();

        $this->assertSame(4, $room->capacityOnDate($this->date(5)));
        $this->assertSame(9, $room->capacityOnDate($this->date(15)));
        $this->assertSame(4, $room->capacityOnDate($this->date(25)));
        $this->assertSame(4, $room->getAvailableUnits($this->date(30), $this->date(32)));
        // A stay that crosses into the period is limited by the smaller capacity
        $this->assertSame(4, $room->getAvailableUnits($this->date(8), $this->date(12)));
    }

    public function test_a_period_can_reduce_capacity_below_the_base_quantity(): void
    {
        $room = $this->room(quantity: 5);
        RoomInventory::factory()->for($room)->period($this->date(5), $this->date(6), 1)->create();
        Booking::factory()->for($room)->stay($this->date(5), $this->date(6))->create();

        $this->assertSame(0, $room->getAvailableUnits($this->date(5), $this->date(6)));
        $this->assertSame(0, $room->getAvailableUnits($this->date(4), $this->date(7)));
        $this->assertSame(5, $room->getAvailableUnits($this->date(7), $this->date(8)));
    }

    public function test_a_zero_quantity_period_closes_the_dates(): void
    {
        $room = $this->room(quantity: 5);
        RoomInventory::factory()->for($room)->period($this->date(5), $this->date(5), 0)->create();

        $this->assertSame(0, $room->getAvailableUnits($this->date(5), $this->date(6)));
        $this->assertSame('closed', $room->getAvailabilityCalendar($this->date(5), $this->date(5))[$this->date(5)]['status']);
    }

    public function test_the_most_recently_saved_overlapping_period_wins(): void
    {
        $room = $this->room(quantity: 5);

        $season = RoomInventory::factory()->for($room)->period($this->date(1), $this->date(30), 20)->create();

        // A later, narrower period reduces capacity inside the season...
        $this->travel(1)->minutes();
        $reduction = RoomInventory::factory()->for($room)->period($this->date(10), $this->date(12), 2)->create();

        $this->assertSame(20, $room->capacityOnDate($this->date(5)));
        $this->assertSame(2, $room->capacityOnDate($this->date(11)));

        // ...and editing the season later makes it win again on the overlap.
        $this->travel(5)->minutes();
        $season->update(['quantity' => 25]);

        $this->assertSame(25, $room->fresh()->capacityOnDate($this->date(11)));

        // ...and the reduction wins again once it is the most recently saved period.
        $this->travel(5)->minutes();
        $reduction->update(['notes' => 'tour group']);

        $this->assertSame(2, $room->fresh()->capacityOnDate($this->date(11)));
    }

    public function test_an_existing_booking_can_be_excluded_from_the_count(): void
    {
        $room = $this->room(quantity: 1);
        $booking = Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->create();

        $this->assertSame(0, $room->getAvailableUnits($this->date(5), $this->date(7)));
        $this->assertSame(1, $room->getAvailableUnits($this->date(5), $this->date(7), $booking->id));
    }

    public function test_invalid_or_absurd_ranges_return_zero_without_looping(): void
    {
        $room = $this->room(quantity: 3);

        $this->assertSame(0, $room->getAvailableUnits($this->date(5), $this->date(5)));
        $this->assertSame(0, $room->getAvailableUnits($this->date(7), $this->date(5)));
        $this->assertSame(0, $room->getAvailableUnits($this->date(1), now()->addYears(20)->toDateString()));
    }

    public function test_price_uses_discount_rooms_and_nights(): void
    {
        $room = $this->room(['price_per_night' => 120, 'discounted_price' => 90]);
        $regular = $this->room(['price_per_night' => 120, 'discounted_price' => null]);

        $this->assertSame(90.0, $room->effective_price_per_night);
        $this->assertSame(90.0 * 3 * 2, $room->priceFor($this->date(1), $this->date(4), 2));
        $this->assertSame(120.0 * 2, $regular->priceFor($this->date(1), $this->date(3)));

        // A "discount" that is not lower than the price is ignored
        $room->discounted_price = 150;
        $this->assertSame(120.0, $room->effective_price_per_night);
    }

    public function test_calendar_reports_capacity_booked_blocked_and_status(): void
    {
        $room = $this->room(quantity: 2);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(6))->create();
        Booking::factory()->for($room)->stay($this->date(6), $this->date(7), 2)->create();

        $calendar = $room->getAvailabilityCalendar($this->date(4), $this->date(7));

        $this->assertSame('open', $calendar[$this->date(4)]['status']);
        $this->assertSame('high', $calendar[$this->date(5)]['status']);
        $this->assertSame('full', $calendar[$this->date(6)]['status']);
        $this->assertSame(['capacity' => 2, 'booked' => 1, 'available' => 1], array_intersect_key(
            $calendar[$this->date(5)],
            array_flip(['capacity', 'booked', 'available'])
        ));
    }

    public function test_date_only_fields_serialize_without_shifting_to_the_previous_day(): void
    {
        // App timezone is Europe/Skopje (UTC+2 in June); Laravel's default JSON would be 2026-06-14T22:00:00Z
        $booking = Booking::factory()->stay('2026-06-15', '2026-06-17')->create();

        $json = $booking->fresh()->toArray();

        $this->assertSame('2026-06-15', substr($json['check_in'], 0, 10));
        $this->assertSame('2026-06-17', substr($json['check_out'], 0, 10));
        $this->assertSame('2026-06-15T00:00:00+02:00', $json['check_in']);
        $this->assertSame('Europe/Skopje', config('app.timezone'));
    }
}
