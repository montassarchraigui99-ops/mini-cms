<?php

namespace Database\Factories;

use App\Models\ClientProfile;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'governorate' => fake()->randomElement(['Tunis', 'Sfax', 'Sousse']),
            'city' => fake()->randomElement(['Tunis Centre', 'Sfax Ville', 'Sousse Centre']),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_CLIENT,
            'account_status' => User::STATUS_ACTIVE,
            'gdpr_consent_at' => now(),
        ];
    }

    public function client(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_CLIENT,
        ])->afterCreating(fn (User $user): ClientProfile => ClientProfile::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'governorate' => $user->governorate,
            'city' => $user->city,
        ]));
    }

    public function supplier(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_SUPPLIER,
            'account_status' => User::STATUS_ACTIVE,
        ])->afterCreating(function (User $user): void {
            SupplierProfile::query()->create([
                'user_id' => $user->id,
                'business_name' => fake()->company(),
                'description' => fake()->sentence(),
                'phone' => $user->phone,
                'verification_status' => SupplierProfile::STATUS_APPROVED,
                'account_status' => SupplierProfile::STATUS_ACTIVE,
                'is_verified' => true,
            ]);

            SupplierServiceArea::query()->create([
                'supplier_id' => $user->id,
                'governorate' => 'Tunis',
                'city' => 'Tunis Centre',
                'zone' => 'Centre-ville',
                'radius_km' => 20,
                'latitude' => 36.8065,
                'longitude' => 10.1815,
            ]);

            $user->supplierCategories()->attach(ServiceCategory::factory()->create());
        });
    }

    public function pendingSupplier(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_SUPPLIER,
            'account_status' => User::STATUS_ACTIVE,
        ])->afterCreating(function (User $user): void {
            SupplierProfile::query()->create([
                'user_id' => $user->id,
                'business_name' => fake()->company(),
                'description' => fake()->sentence(),
                'phone' => $user->phone,
                'verification_status' => SupplierProfile::STATUS_PENDING,
                'account_status' => SupplierProfile::STATUS_ACTIVE,
            ]);

            $user->supplierCategories()->attach(ServiceCategory::factory()->create());
        });
    }

    public function suspendedSupplier(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_SUPPLIER,
            'account_status' => User::STATUS_ACTIVE,
        ])->afterCreating(function (User $user): void {
            SupplierProfile::query()->create([
                'user_id' => $user->id,
                'business_name' => fake()->company(),
                'description' => fake()->sentence(),
                'phone' => $user->phone,
                'verification_status' => SupplierProfile::STATUS_APPROVED,
                'account_status' => SupplierProfile::STATUS_SUSPENDED,
                'suspension_reason' => 'Suspension de démonstration',
            ]);
        });
    }

    public function banned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'account_status' => User::STATUS_BANNED,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_ADMIN,
            'name' => 'Administrateur ServiceHub',
            'email' => fake()->unique()->safeEmail(),
        ]);
    }
}
