<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => ServiceRequest::factory(),
            'client_id' => User::factory()->client(),
            'supplier_id' => User::factory()->supplier(),
        ];
    }
}
