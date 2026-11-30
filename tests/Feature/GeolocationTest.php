<?php

use App\Models\Service;
use App\Models\User;

it('returns only services covered by the requested coordinates', function () {
    $nearSupplier = User::factory()->supplier()->create();
    $nearService = Service::factory()->approved()->for($nearSupplier, 'supplier')->create([
        'title' => 'Plomberie Tunis centre',
    ]);

    $farSupplier = User::factory()->supplier()->create();
    $farSupplier->serviceAreas()->update([
        'latitude' => 34.7406,
        'longitude' => 10.7603,
    ]);
    $farService = Service::factory()->approved()->for($farSupplier, 'supplier')->create([
        'title' => 'Plomberie Sfax',
    ]);

    $this->get(route('catalog.index', ['latitude' => 36.8065, 'longitude' => 10.1815]))
        ->assertOk()
        ->assertSee('Résultats rapprochés selon votre position.')
        ->assertSee($nearService->title)
        ->assertDontSee($farService->title);
});

it('falls back to a city filter message when no supplier covers the coordinates', function () {
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service hors rayon',
    ]);

    $this->get(route('catalog.index', ['latitude' => 0, 'longitude' => 0]))
        ->assertOk()
        ->assertSee('Aucun fournisseur dans ce rayon. Essayez le filtre par ville.')
        ->assertDontSee($service->title);
});

it('filters by governorate and city without exposing stored coordinates', function () {
    $supplier = User::factory()->supplier()->create([
        'governorate' => 'Sfax',
        'city' => 'Sfax Ville',
    ]);
    $supplier->serviceAreas()->update([
        'governorate' => 'Sfax',
        'city' => 'Sfax Ville',
    ]);
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Ménage à Sfax Ville',
    ]);

    $this->get(route('catalog.index', ['gouvernorat' => 'Sfax', 'ville' => 'Sfax Ville']))
        ->assertOk()
        ->assertSee('Résultats filtrés par ville ou gouvernorat.')
        ->assertSee($service->title)
        ->assertDontSee('36.8065')
        ->assertDontSee('10.1815');
});

it('validates coordinates with French messages', function () {
    $this->get(route('catalog.index', ['latitude' => 100, 'longitude' => 200]))
        ->assertSessionHasErrors([
            'latitude' => 'La valeur de latitude doit être comprise entre -90 et 90.',
            'longitude' => 'La valeur de longitude doit être comprise entre -180 et 180.',
        ]);
});
