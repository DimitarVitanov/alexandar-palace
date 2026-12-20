<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomInventory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomInventory>
 */
class RoomInventoryFactory extends Factory
{
    protected $model = RoomInventory::class;

    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'date_from' => now()->toDateString(),
            'date_to' => now()->addMonth()->toDateString(),
            'quantity' => 10,
            'notes' => null,
        ];
    }

    public function period(string $from, string $to, int $quantity): static
    {
        return $this->state(fn () => [
            'date_from' => $from,
            'date_to' => $to,
            'quantity' => $quantity,
        ]);
    }
}
