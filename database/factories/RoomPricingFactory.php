<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomPricing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomPricing>
 */
class RoomPricingFactory extends Factory
{
    protected $model = RoomPricing::class;

    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'date' => now()->toDateString(),
            'price' => 150,
        ];
    }

    public function on(string $date, float $price): static
    {
        return $this->state(fn () => ['date' => $date, 'price' => $price]);
    }
}
