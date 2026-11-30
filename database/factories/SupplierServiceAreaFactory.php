<?php

namespace Database\Factories;

use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierServiceArea>
 */
class SupplierServiceAreaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => User::factory()->supplier(),
            'governorate' => 'Tunis',
            'city' => 'Tunis Centre',
            'zone' => fake()->streetName(),
            'radius_km' => 20,
            'latitude' => 36.8065,
            'longitude' => 10.1815,
        ];
    }
}
