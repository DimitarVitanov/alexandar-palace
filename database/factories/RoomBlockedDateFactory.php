<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomBlockedDate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomBlockedDate>
 */
class RoomBlockedDateFactory extends Factory
{
    protected $model = RoomBlockedDate::class;

    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'blocked_date' => now()->addDays(10)->toDateString(),
            'blocked_units' => null, // null = the whole room type
            'reason' => 'Maintenance',
        ];
    }
}
