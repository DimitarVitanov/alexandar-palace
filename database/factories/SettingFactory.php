<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'value' => fake()->word(),
            'type' => 'text',
            'group' => 'general',
            'label' => ['en' => 'Label'],
        ];
    }

    /**
     * Shortcut: Setting::factory()->keyValue('congress_contact_emails', 'a@x.com, b@x.com')->create().
     */
    public function keyValue(string $key, mixed $value): static
    {
        return $this->state(fn () => ['key' => $key, 'value' => $value]);
    }
}
