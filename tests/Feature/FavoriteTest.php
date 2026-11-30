<?php

use App\Models\Favorite;
use App\Models\User;

it('redirects guests away from favorite pages', function () {
    $supplier = User::factory()->supplier()->create();
    $favorite = Favorite::factory()->create();

    $this->get(route('favorites.index'))->assertRedirect(route('login'));
    $this->post(route('favorites.store', $supplier))->assertRedirect(route('login'));
    $this->delete(route('favorites.destroy', $favorite))->assertRedirect(route('login'));
});

it('forbids suppliers from using client favorites', function () {
    $supplier = User::factory()->supplier()->create();
    $otherSupplier = User::factory()->supplier()->create();

    $this->actingAs($supplier)->get(route('favorites.index'))->assertForbidden();
    $this->actingAs($supplier)->post(route('favorites.store', $otherSupplier))->assertForbidden();
});

it('lets a client add an approved supplier only once', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create(['name' => 'Atelier Favori']);

    $response = $this->actingAs($client)->post(route('favorites.store', $supplier));

    $response
        ->assertSessionHas('success', 'Le fournisseur a été ajouté à vos favoris.');

    $this->actingAs($client)->post(route('favorites.store', $supplier));

    expect(Favorite::query()->where('client_id', $client->id)->count())->toBe(1);

    $this->assertDatabaseHas('favorites', [
        'client_id' => $client->id,
        'supplier_id' => $supplier->id,
    ]);
});

it('refuses to favorite a supplier pending verification', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->pendingSupplier()->create();

    $this->actingAs($client)->post(route('favorites.store', $supplier))->assertNotFound();

    expect(Favorite::query()->count())->toBe(0);
});

it('lets a client remove only their own favorites', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $favorite = Favorite::factory()
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create();

    $this->actingAs($client)->delete(route('favorites.destroy', $favorite))
        ->assertSessionHas('success', 'Le fournisseur a été retiré de vos favoris.');

    expect(Favorite::query()->count())->toBe(0);

    $otherFavorite = Favorite::factory()->create();

    $this->actingAs($client)->delete(route('favorites.destroy', $otherFavorite))->assertForbidden();
});

it('lists only the client favorites without publishing GPS coordinates', function () {
    $client = User::factory()->client()->create();
    $ownSupplier = User::factory()->supplier()->create();
    $otherSupplier = User::factory()->supplier()->create();
    $ownSupplier->supplierProfile()->update(['business_name' => 'Mon fournisseur favori']);
    $otherSupplier->supplierProfile()->update(['business_name' => 'Fournisseur d’un autre client']);

    Favorite::factory()->for($client, 'client')->for($ownSupplier, 'supplier')->create();
    Favorite::factory()->for($otherSupplier, 'supplier')->create();

    $this->actingAs($client)->get(route('favorites.index'))
        ->assertOk()
        ->assertSee('Mon fournisseur favori')
        ->assertDontSee('Fournisseur d’un autre client')
        ->assertDontSee('36.8065')
        ->assertDontSee('10.1815');
});
