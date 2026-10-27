<?php

namespace Database\Factories;

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use App\Models\FormSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FormSubmission>
 */
class FormSubmissionFactory extends Factory
{
    /**
     * Message de contact reçu, non traité.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();
        $email = fake()->safeEmail();

        return [
            'type' => FormType::Contact,
            'reference' => 'MSG-'.now()->year.'-'.fake()->unique()->numerify('#####'),
            'status' => SubmissionStatus::Received,
            'name' => $name,
            'email' => $email,
            'phone' => null,
            'subject' => 'Question générale',
            'data' => ['nom' => $name, 'email' => $email, 'objet' => 'Question générale', 'message' => fake()->paragraph()],
            'attachments' => null,
        ];
    }

    public function ofType(FormType $type): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
            'reference' => $type->prefix().'-'.now()->year.'-'.fake()->unique()->numerify('#####'),
        ]);
    }

    public function withStatus(SubmissionStatus $status): static
    {
        return $this->state(fn (array $attributes) => ['status' => $status]);
    }
}
