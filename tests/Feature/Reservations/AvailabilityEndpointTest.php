<?php

namespace Tests\Feature\Reservations;

use App\Models\Booking;
use App\Models\RoomInventory;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

class AvailabilityEndpointTest extends ReservationTestCase
{
    public function test_reports_available_rooms(): void
    {
        $room = $this->room(quantity: 3);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->create();

        $this->getJson("/api/rooms/{$room->id}/availability?check_in={$this->date(5)}&check_out={$this->date(7)}&rooms_count=2")
            ->assertOk()
            ->assertJson(['available' => true, 'available_rooms' => 2, 'requested_rooms' => 2]);

        $this->getJson("/api/rooms/{$room->id}/availability?check_in={$this->date(5)}&check_out={$this->date(7)}&rooms_count=3")
            ->assertOk()
            ->assertJson(['available' => false, 'available_rooms' => 2]);
    }

    public function test_uses_base_quantity_outside_inventory_periods(): void
    {
        $room = $this->room(quantity: 4);
        RoomInventory::factory()->for($room)->period($this->date(1), $this->date(3), 10)->create();

        $this->get("/api/rooms/{$room->id}/availability?check_in={$this->date(20)}&check_out={$this->date(22)}")
            ->assertOk()
            ->assertJson(['available' => true, 'available_rooms' => 4]);
    }

    public function test_missing_dates_keep_the_old_soft_response(): void
    {
        $room = $this->room();

        $this->get("/api/rooms/{$room->id}/availability")
            ->assertOk()
            ->assertJson(['available' => false, 'available_rooms' => 0]);
    }

    public function test_invalid_past_or_too_long_ranges_return_422_instead_of_500(): void
    {
        $room = $this->room();

        foreach ([
            'check_in=garbage&check_out='.$this->date(3),
            'check_in='.$this->date(-3).'&check_out='.$this->date(2),
            'check_in='.$this->date(5).'&check_out='.$this->date(4),
            'check_in='.$this->date(1).'&check_out='.$this->date(400),
            'check_in='.$this->date(1).'&check_out='.$this->date(3).'&rooms_count=0',
        ] as $query) {
            $this->get("/api/rooms/{$room->id}/availability?{$query}")
                ->assertStatus(422);
        }
    }

    public function test_inactive_rooms_are_not_exposed(): void
    {
        $room = $this->room(['is_active' => false]);

        $this->get("/api/rooms/{$room->id}/availability?check_in={$this->date(1)}&check_out={$this->date(3)}")
            ->assertNotFound();
    }

    public function test_the_unused_availability_calendar_endpoint_was_removed(): void
    {
        $room = $this->room();

        $this->assertFalse(Route::has('rooms.availability.calendar'));
        $this->get("/api/rooms/{$room->id}/availability-calendar")->assertNotFound();
    }

    public function test_rooms_page_filters_by_availability_and_ignores_invalid_dates(): void
    {
        $free = $this->room(['sort_order' => 1], quantity: 1);
        $full = $this->room(['sort_order' => 2], quantity: 1);
        Booking::factory()->for($full)->stay($this->date(5), $this->date(7))->confirmed()->create();

        $this->get("/rooms?check_in={$this->date(5)}&check_out={$this->date(7)}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Rooms/Index')
                ->where('searchParams.total_results', 1)
                ->where('rooms.0.id', $free->id));

        foreach ([
            'check_in=nonsense&check_out=also-nonsense',
            'check_in='.$this->date(-5).'&check_out='.$this->date(-3),
            'check_in='.$this->date(1).'&check_out='.now()->addYears(30)->toDateString(),
        ] as $query) {
            $this->get("/rooms?{$query}")
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->where('searchParams.total_results', 2)
                    ->where('searchParams.check_in', null));
        }
    }
}
