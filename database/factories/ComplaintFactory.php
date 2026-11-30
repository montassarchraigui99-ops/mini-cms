<?php

namespace Database\Factories;

use App\Models\Complaint;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => User::factory()->client(),
            'request_id' => ServiceRequest::factory(),
            'subject' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'status' => Complaint::STATUS_RECEIVED,
        ];
    }
}
