<?php

namespace Database\Factories;

use App\Models\SpaBooking;
use App\Models\SpaService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpaBooking>
 */
class SpaBookingFactory extends Factory
{
    protected $model = SpaBooking::class;

    public function definition(): array
    {
        return [
            'spa_service_id' => SpaService::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+389 70 333 444',
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'guests' => 1,
            'total_price' => 50,
            'status' => SpaBooking::STATUS_PENDING,
            'payment_status' => SpaBooking::PAYMENT_UNPAID,
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'confirmed_at' => $status === SpaBooking::STATUS_CONFIRMED ? now() : null,
            'cancelled_at' => $status === SpaBooking::STATUS_CANCELLED ? now() : null,
        ]);
    }
}
