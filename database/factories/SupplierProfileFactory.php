<?php

namespace Database\Factories;

use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierProfile>
 */
class SupplierProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => User::ROLE_SUPPLIER]),
            'business_name' => fake()->company(),
            'description' => fake()->sentence(),
            'phone' => fake()->phoneNumber(),
            'verification_status' => SupplierProfile::STATUS_APPROVED,
            'account_status' => SupplierProfile::STATUS_ACTIVE,
            'is_verified' => true,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'verification_status' => SupplierProfile::STATUS_PENDING,
            'is_verified' => false,
        ]);
    }
}
