<?php

namespace Database\Factories;

use App\Models\Quote;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quote>
 */
class QuoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => ServiceRequest::factory(),
            'supplier_id' => User::factory()->supplier(),
            'price' => fake()->randomFloat(2, 50, 500),
            'description' => fake()->paragraph(),
            'duration_days' => fake()->numberBetween(1, 10),
            'available_from' => today()->addDay(),
            'valid_until' => today()->addDays(14),
            'status' => Quote::STATUS_PENDING,
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Quote::STATUS_ACCEPTED,
        ]);
    }
}
