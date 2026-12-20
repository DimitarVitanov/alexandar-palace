<?php

namespace Tests\Feature\Admin;

use App\Mail\BookingAdminNotification;
use App\Mail\BookingCancelled;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomInventory;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Feature\Reservations\ReservationTestCase;

class RoomAdminTest extends ReservationTestCase
{
    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => ['en' => 'Deluxe Room', 'mk' => 'Делукс Соба'],
            'description' => ['en' => 'Nice', 'mk' => 'Убава'],
            'short_description' => ['en' => 'Nice', 'mk' => 'Убава'],
            'price_per_night' => 120,
            'discounted_price' => null,
            'quantity' => 12,
            'max_guests' => 2,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 1,
        ], $overrides);
    }

    public function test_quantity_is_saved_as_the_single_capacity_source(): void
    {
        $room = Room::factory()->create(['slug' => 'deluxe', 'quantity' => 2, 'total_units' => 15, 'available_quantity' => 2]);

        $this->actingAs($this->admin())->put("/admin/rooms/{$room->slug}", $this->payload())
            ->assertSessionHasNoErrors();

        $room->refresh();
        $this->assertSame(12, (int) $room->quantity);
        $this->assertSame(12, (int) $room->total_units);
        $this->assertSame(12, (int) $room->available_quantity);
        $this->assertSame(12, $room->getAvailableUnits($this->date(1), $this->date(2)));
    }

    public function test_discounted_price_must_be_below_the_regular_price(): void
    {
        $room = Room::factory()->create(['slug' => 'deluxe']);
        $admin = $this->admin();

        $this->actingAs($admin)->put("/admin/rooms/{$room->slug}", $this->payload(['discounted_price' => 150]))
            ->assertSessionHasErrors('discounted_price');
        $this->actingAs($admin)->put("/admin/rooms/{$room->slug}", $this->payload(['discounted_price' => -1]))
            ->assertSessionHasErrors('discounted_price');
        $this->actingAs($admin)->put("/admin/rooms/{$room->slug}", $this->payload(['discounted_price' => 99]))
            ->assertSessionHasNoErrors();

        $this->assertEquals(99, (float) $room->fresh()->discounted_price);
    }

    public function test_room_availability_screen_shows_base_capacity(): void
    {
        $room = $this->room(quantity: 6);
        RoomInventory::factory()->for($room)->period($this->date(10), $this->date(12), 2)->create();

        $this->actingAs($this->admin())->get("/admin/room-availability?room_id={$room->id}&start=".now()->format('Y-m-01'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/RoomInventory/Index')
                ->where('rooms.0.base_capacity', 6)
                ->where('calendar.'.(now()->day + 9).'.capacity', 2)
                ->where('calendar.'.(now()->day + 19).'.capacity', 6));
    }

    public function test_admin_can_add_an_inventory_period_that_reduces_capacity(): void
    {
        $room = $this->room(quantity: 6);

        $this->actingAs($this->admin())->post("/admin/rooms/{$room->id}/availability", [
            'date_from' => $this->date(3), 'date_to' => $this->date(4), 'quantity' => 1, 'notes' => 'renovation',
        ])->assertSessionHasNoErrors();

        $this->assertSame(1, $room->fresh()->getAvailableUnits($this->date(3), $this->date(5)));
        $this->assertSame(6, $room->fresh()->getAvailableUnits($this->date(5), $this->date(6)));
    }

    public function test_booking_emails_show_the_translated_room_name(): void
    {
        $room = $this->room(['name' => ['en' => 'Junior Suite', 'mk' => 'Јуниор Апартман']]);
        $booking = Booking::factory()->for($room)->create(['locale' => 'mk']);

        $cancelled = (new BookingCancelled($booking->load('room'), 'mk'))->render();
        $this->assertStringContainsString('Јуниор Апартман', $cancelled);
        $this->assertStringNotContainsString('Selected room', $cancelled);

        $admin = (new BookingAdminNotification($booking))->render();
        $this->assertStringContainsString('Junior Suite', $admin);
        $this->assertStringNotContainsString('Not specified', $admin);
    }
}
