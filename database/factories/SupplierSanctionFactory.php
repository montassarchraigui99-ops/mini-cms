<?php

namespace Database\Factories;

use App\Models\SupplierSanction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierSanction>
 */
class SupplierSanctionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => User::factory()->supplier(),
            'admin_id' => User::factory()->admin(),
            'sanction_type' => SupplierSanction::TYPE_WARNING,
            'reason' => fake()->sentence(),
            'start_date' => today(),
            'status' => 'active',
        ];
    }
}
