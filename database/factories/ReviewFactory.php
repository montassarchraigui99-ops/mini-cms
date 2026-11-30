<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => ServiceRequest::factory()->completed(),
            'client_id' => User::factory()->client(),
            'supplier_id' => User::factory()->supplier(),
            'service_id' => null,
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'moderation_status' => Review::STATUS_PUBLISHED,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes): array => [
            'moderation_status' => Review::STATUS_HIDDEN,
        ]);
    }
}
