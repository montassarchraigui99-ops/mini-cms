<?php

use App\Models\Quote;
use App\Models\Service;
use App\Models\User;

it('formats service prices in Tunisian dinars', function () {
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'price_amount' => 85.5,
    ]);

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertSee('85,50 DT')
        ->assertDontSee('€');

    expect($service->priceLabel())->toBe('85,50 DT');
});

it('formats quote prices in Tunisian dinars', function () {
    $quote = Quote::factory()->create(['price' => 140]);

    expect($quote->priceLabel())->toBe('140,00 DT');
});
