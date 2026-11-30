<?php

namespace Database\Factories;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => User::factory()->client(),
            'supplier_id' => null,
            'service_id' => null,
            'category_id' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'desired_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'status' => ServiceRequest::STATUS_PENDING,
        ];
    }

    public function quoted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceRequest::STATUS_QUOTED,
        ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceRequest::STATUS_ACCEPTED,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceRequest::STATUS_IN_PROGRESS,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceRequest::STATUS_COMPLETED,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceRequest::STATUS_CANCELLED,
        ]);
    }
}
