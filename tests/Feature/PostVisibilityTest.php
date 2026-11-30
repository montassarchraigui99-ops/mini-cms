<?php

use App\Models\Review;
use App\Models\Service;
use App\Models\User;

it('renders the public home and about pages', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('ServiceHub')
        ->assertSee('Services de proximité');

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('ServiceHub');
});

it('publishes approved services on the home page but not pending ones', function () {
    $supplier = User::factory()->supplier()->create();

    $approved = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service public mis en avant',
    ]);
    $pending = Service::factory()->pending()->for($supplier, 'supplier')->create([
        'title' => 'Service en attente non public',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($approved->title)
        ->assertDontSee($pending->title);
});

it('never publishes precise GPS coordinates on public pages', function () {
    $supplier = User::factory()->supplier()->create([
        'latitude' => 36.8065,
        'longitude' => 10.1815,
    ]);
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service public sans coordonnées',
    ]);

    $this->get(route('catalog.index'))->assertDontSee('36.8065')->assertDontSee('10.1815');
    $this->get(route('catalog.service', $service->slug))->assertDontSee('36.8065')->assertDontSee('10.1815');
    $this->get(route('suppliers.show', $supplier))->assertDontSee('36.8065')->assertDontSee('10.1815');
});

it('hides reviews that are still hidden from public service pages', function () {
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create();
    $review = Review::factory()
        ->for($service, 'service')
        ->for($supplier, 'supplier')
        ->hidden()
        ->create(['comment' => 'Avis privé en attente de modération']);

    $this->get(route('catalog.service', $service->slug))
        ->assertOk()
        ->assertDontSee($review->comment);
});
