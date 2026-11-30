<?php

use App\Models\User;

it('redirects each role to its own dashboard after login', function (string $role, string $routeName) {
    $user = User::factory()->create(['role' => $role]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertRedirect(route($routeName))
        ->assertSessionHas('success', 'Vous êtes connecté.');

    $this->assertAuthenticatedAs($user);
})->with([
    'client' => [User::ROLE_CLIENT, 'client.dashboard'],
    'supplier' => [User::ROLE_SUPPLIER, 'supplier.dashboard'],
    'admin' => [User::ROLE_ADMIN, 'admin.dashboard'],
]);

it('rejects invalid credentials with a French error', function () {
    $user = User::factory()->client()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
    ]);

    $this->assertGuest();
});

it('refuses to authenticate a banned account', function () {
    $user = User::factory()->client()->banned()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Ce compte est banni.',
    ]);

    $this->assertGuest();
});

it('logs out a banned user on the next request', function () {
    $user = User::factory()->client()->create();

    $this->actingAs($user)->get(route('client.dashboard'))->assertOk();

    $user->update(['account_status' => User::STATUS_BANNED]);

    $response = $this->actingAs($user)->get(route('client.dashboard'));

    $response
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => 'Ce compte est banni.']);

    $this->assertGuest();
});

it('logs out an authenticated user', function () {
    $user = User::factory()->client()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response
        ->assertRedirect(route('home'))
        ->assertSessionHas('success', 'Vous êtes déconnecté.');

    $this->assertGuest();
});
