<?php

namespace Tests\Feature\Reservations;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Shared setup for reservation tests: in-memory DB, faked mail and a fixed "now"
 * (Wednesday 10 June 2026, 12:00 Europe/Skopje).
 */
abstract class ReservationTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        $this->travelTo(Carbon::parse('2026-06-10 12:00:00', 'Europe/Skopje'));
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    protected function room(array $attributes = [], int $quantity = 5): Room
    {
        return Room::factory()->quantity($quantity)->create($attributes + [
            'price_per_night' => 100,
            'discounted_price' => null,
            'max_guests' => 2,
            'is_active' => true,
        ]);
    }

    protected function date(int $daysFromNow): string
    {
        return now()->addDays($daysFromNow)->toDateString();
    }

    /**
     * Valid public booking payload for $room.
     */
    protected function bookingPayload(Room $room, array $overrides = []): array
    {
        return array_merge([
            'room_id' => $room->id,
            'rooms_count' => 1,
            'name' => 'Ana',
            'last_name' => 'Petrova',
            'email' => 'ana@example.com',
            'phone' => '+389 70 123 456',
            'passport_id' => 'A1234567',
            'check_in' => $this->date(5),
            'check_out' => $this->date(7),
            'adults' => 1,
            'children' => 0,
            'special_requests' => null,
        ], $overrides);
    }
}
