<?php

use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\User;

it('offers only public registration paths', function () {
    $response = $this->get(route('register'));

    $response
        ->assertOk()
        ->assertSee('Créer mon compte client')
        ->assertSee('Envoyer ma candidature')
        ->assertDontSee('value="admin"')
        ->assertDontSee('name="role"');
});

it('creates an active client account even when an admin role is submitted', function () {
    $response = $this->post(route('register.client.store'), [
        'first_name' => 'Camille',
        'last_name' => 'Dupont',
        'email' => 'camille@example.com',
        'phone' => '0612345678',
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
        'password' => 'password',
        'password_confirmation' => 'password',
        'consent' => '1',
        'role' => User::ROLE_ADMIN,
    ]);

    $response
        ->assertRedirect(route('client.dashboard'))
        ->assertSessionHasNoErrors();

    $user = User::query()->where('email', 'camille@example.com')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_CLIENT)
        ->and($user->account_status)->toBe(User::STATUS_ACTIVE)
        ->and($user->gdpr_consent_at)->not->toBeNull();

    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseHas('client_profiles', ['user_id' => $user->id]);
});

it('creates a supplier account pending verification even when an approved status is submitted', function () {
    $category = ServiceCategory::factory()->create();

    $response = $this->post(route('register.supplier.store'), [
        'first_name' => 'Sofia',
        'last_name' => 'Trabelsi',
        'email' => 'sofia@example.com',
        'phone' => '0623456789',
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
        'business_name' => 'Sofia Services',
        'description' => 'Prestations de plomberie et de maintenance à domicile.',
        'category_ids' => [$category->id],
        'zone' => 'Centre-ville',
        'radius_km' => 20,
        'password' => 'password',
        'password_confirmation' => 'password',
        'consent' => '1',
        'role' => User::ROLE_ADMIN,
        'verification_status' => SupplierProfile::STATUS_APPROVED,
    ]);

    $response
        ->assertRedirect(route('supplier.dashboard'))
        ->assertSessionHasNoErrors();

    $user = User::query()->where('email', 'sofia@example.com')->firstOrFail();
    $profile = SupplierProfile::query()->where('user_id', $user->id)->firstOrFail();

    expect($user->role)->toBe(User::ROLE_SUPPLIER)
        ->and($profile->verification_status)->toBe(SupplierProfile::STATUS_PENDING)
        ->and($profile->is_verified)->toBeFalse();

    $this->assertDatabaseHas('supplier_categories', [
        'supplier_id' => $user->id,
        'category_id' => $category->id,
    ]);
    $this->assertDatabaseHas('supplier_service_areas', [
        'supplier_id' => $user->id,
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
        'radius_km' => 20,
    ]);
    $this->assertAuthenticatedAs($user);
});

it('requires GDPR consent in French', function () {
    $response = $this->post(route('register.client.store'), [
        'first_name' => 'Camille',
        'last_name' => 'Dupont',
        'email' => 'camille@example.com',
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors([
        'consent' => 'Le champ consentement RGPD est obligatoire.',
    ]);

    $this->assertDatabaseMissing('users', ['email' => 'camille@example.com']);
});
