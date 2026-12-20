<?php

namespace Database\Factories;

use App\Models\CourtSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourtSetting>
 */
class CourtSettingFactory extends Factory
{
    protected $model = CourtSetting::class;

    public function definition(): array
    {
        return [
            'court_type' => 'tennis',
            'name' => 'Tennis Court '.fake()->randomLetter(),
            'name_translations' => ['en' => 'Tennis Court', 'mk' => 'Тенис Терен'],
            // Next free number for the type (a migration already inserts a grass tennis court)
            'court_number' => fn (array $attributes) => (int) CourtSetting::where('court_type', $attributes['court_type'])->max('court_number') + 1,
            'available_slots' => ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'],
            'slot_duration' => 60,
            'price_per_slot' => 400,
            'price_options' => [[
                'key' => 'standard',
                'label' => ['en' => 'Standard', 'mk' => 'Стандардно'],
                'units' => 1,
                'bands' => [
                    ['until' => '15:00', 'price' => 400],
                    ['until' => '19:00', 'price' => 500],
                    ['until' => null, 'price' => 600],
                ],
            ]],
            'capacity' => 1,
            'max_players' => 4,
            'is_active' => true,
            'description' => 'Hard surface tennis court',
            'image' => 'img/courts/tennis-court.svg',
            'blocked_dates' => [],
            'sort_order' => 0,
        ];
    }

    /**
     * Basketball court with two hoops: "hoop" uses 1 unit, "full" uses both.
     */
    public function basketball(): static
    {
        return $this->state(fn () => [
            'court_type' => 'basketball',
            'name' => 'Basketball Court',
            'capacity' => 2,
            'max_players' => 10,
            'price_per_slot' => 650,
            'price_options' => [
                ['key' => 'hoop', 'label' => ['en' => 'One hoop', 'mk' => 'Еден кош'], 'units' => 1, 'bands' => [['until' => null, 'price' => 650]]],
                ['key' => 'full', 'label' => ['en' => 'Full court', 'mk' => 'Цел терен'], 'units' => 2, 'bands' => [['until' => null, 'price' => 1300]]],
            ],
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
