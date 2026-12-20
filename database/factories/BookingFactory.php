<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $checkIn = now()->addDays(10)->startOfDay();

        return [
            'room_id' => Room::factory(),
            'rooms_count' => 1,
            'name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+389 70 000 000',
            'passport_id' => 'P'.fake()->numerify('#######'),
            'locale' => 'en',
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkIn->copy()->addDays(2)->toDateString(),
            'adults' => 1,
            'children' => 0,
            'total_price' => 200,
            'status' => Booking::STATUS_PENDING,
            'payment_status' => Booking::PAYMENT_UNPAID,
        ];
    }

    public function stay(string $checkIn, string $checkOut, int $roomsCount = 1): static
    {
        return $this->state(fn () => [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'rooms_count' => $roomsCount,
            'adults' => max(1, $roomsCount),
        ]);
    }

    public function status(string $status): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'confirmed_at' => in_array($status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN, Booking::STATUS_CHECKED_OUT], true) ? now() : null,
            'cancelled_at' => $status === Booking::STATUS_CANCELLED ? now() : null,
        ]);
    }

    public function confirmed(): static
    {
        return $this->status(Booking::STATUS_CONFIRMED);
    }

    public function cancelled(): static
    {
        return $this->status(Booking::STATUS_CANCELLED);
    }
}
