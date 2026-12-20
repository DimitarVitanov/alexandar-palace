<?php

namespace Database\Factories;

use App\Models\EmailTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmailTemplate>
 */
class EmailTemplateFactory extends Factory
{
    protected $model = EmailTemplate::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'name' => fake()->words(3, true),
            'subject' => ['en' => 'Subject', 'mk' => 'Наслов'],
            'body' => ['en' => 'Hello {{name}}', 'mk' => 'Здраво {{name}}'],
            'description' => null,
            'available_variables' => ['name'],
            'is_active' => true,
            'recipient_emails' => [],
        ];
    }

    public function recipients(array $emails): static
    {
        return $this->state(fn () => ['recipient_emails' => $emails]);
    }
}
