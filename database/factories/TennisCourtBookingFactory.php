<?php

namespace Database\Factories;

use App\Models\CourtSetting;
use App\Models\TennisCourtBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TennisCourtBooking>
 */
class TennisCourtBookingFactory extends Factory
{
    protected $model = TennisCourtBooking::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+389 70 111 222',
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'court_type' => 'tennis',
            'court_number' => 1,
            'price_option' => 'standard',
            'units' => 1,
            'total_price' => 400,
            'players' => 2,
            'message' => null,
            'status' => TennisCourtBooking::STATUS_PENDING,
            'locale' => 'en',
            'is_read' => false,
        ];
    }

    public function forCourt(CourtSetting $court): static
    {
        return $this->state(fn () => [
            'court_type' => $court->court_type,
            'court_number' => $court->court_number,
        ]);
    }

    public function status(string $status): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'confirmed_at' => $status === TennisCourtBooking::STATUS_CONFIRMED ? now() : null,
        ]);
    }
}
