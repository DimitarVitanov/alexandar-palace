<?php

namespace Database\Factories;

use App\Models\SpaAvailability;
use App\Models\SpaService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SpaService>
 */
class SpaServiceFactory extends Factory
{
    protected $model = SpaService::class;

    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'name' => ['en' => ucfirst($name), 'mk' => ucfirst($name)],
            'description' => ['en' => fake()->sentence(), 'mk' => fake()->sentence()],
            'duration_minutes' => 60,
            'price' => 50,
            'discounted_price' => null,
            'category' => 'massage',
            'max_guests' => 2,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }

    /**
     * Open every day from $open to $close with $concurrent parallel bookings.
     */
    public function open(string $open = '09:00', string $close = '18:00', int $concurrent = 1): static
    {
        return $this->afterCreating(function (SpaService $service) use ($open, $close, $concurrent) {
            for ($day = 0; $day <= 6; $day++) {
                SpaAvailability::create([
                    'spa_service_id' => $service->id,
                    'day_of_week' => $day,
                    'open_time' => $open,
                    'close_time' => $close,
                    'slot_duration_minutes' => $service->duration_minutes,
                    'max_concurrent_bookings' => $concurrent,
                    'is_available' => true,
                ]);
            }
        });
    }
}
