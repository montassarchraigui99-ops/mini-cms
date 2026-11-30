<?php

use App\Models\Quote;
use App\Models\RequestRecipient;
use App\Models\ServiceRequest;
use App\Models\User;

function createQuoteFor(ServiceRequest $serviceRequest, User $supplier, string $description): Quote
{
    return Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
        'price' => 150,
        'description' => $description,
        'valid_until' => today()->addDays(7),
    ]);
}

function validQuotePayload(array $overrides = []): array
{
    return array_merge([
        'price' => 150,
        'description' => 'Remplacement du flexible et vérification de l’étanchéité.',
        'duration_days' => 2,
        'available_from' => today()->addDay()->toDateString(),
        'valid_until' => today()->addDays(7)->toDateString(),
    ], $overrides);
}

it('forwards an invited supplier quote to the client', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    RequestRecipient::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);

    $response = $this->actingAs($supplier)->post(
        route('quotes.store', $serviceRequest),
        validQuotePayload()
    );

    $quote = Quote::query()->firstOrFail();

    $response
        ->assertRedirect(route('requests.show', $serviceRequest))
        ->assertSessionHas('success', 'Votre devis a été envoyé au client.');

    expect($quote->supplier_id)->toBe($supplier->id)
        ->and($serviceRequest->refresh()->status)->toBe(ServiceRequest::STATUS_QUOTED);

    $this->assertDatabaseHas('request_recipients', [
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
        'response_status' => RequestRecipient::RESPONSE_RESPONDED,
    ]);
    $this->assertDatabaseHas('notifications', [
        'user_id' => $client->id,
        'type' => 'request_status',
        'message' => 'Un fournisseur a envoyé un devis pour votre demande.',
    ]);
});

it('refuses a second quote from the same supplier', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    RequestRecipient::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);

    Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ] + validQuotePayload());

    $this->actingAs($supplier)->post(route('quotes.store', $serviceRequest), validQuotePayload())
        ->assertSessionHasErrors([
            'price' => 'Vous avez déjà envoyé un devis pour cette demande.',
        ]);

    expect(Quote::query()->count())->toBe(1);
});

it('forbids a supplier who was not invited to quote', function () {
    $client = User::factory()->client()->create();
    $invited = User::factory()->supplier()->create();
    $outsider = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    RequestRecipient::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $invited->id,
    ]);

    $this->actingAs($outsider)
        ->post(route('quotes.store', $serviceRequest), validQuotePayload())
        ->assertForbidden();
});

it('reports missing quote fields in French', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    RequestRecipient::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);

    $this->actingAs($supplier)->post(route('quotes.store', $serviceRequest), [])
        ->assertSessionHasErrors([
            'price' => 'Le champ prix est obligatoire.',
            'description' => 'Le champ description est obligatoire.',
            'valid_until' => 'Le champ date d’expiration est obligatoire.',
        ]);
});

it('rejects an expiry date before the availability date', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    RequestRecipient::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);

    $this->actingAs($supplier)->post(route('quotes.store', $serviceRequest), validQuotePayload([
        'available_from' => today()->addDays(3)->toDateString(),
        'valid_until' => today()->addDay()->toDateString(),
    ]))->assertSessionHasErrors([
        'valid_until' => 'La date d’expiration doit être postérieure à la date de disponibilité.',
    ]);
});

it('accepts a quote, declines the others and opens a conversation', function () {
    $client = User::factory()->client()->create();
    $firstSupplier = User::factory()->supplier()->create();
    $secondSupplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create([
        'status' => ServiceRequest::STATUS_QUOTED,
    ]);

    $chosen = Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $firstSupplier->id,
    ] + validQuotePayload(['price' => 100]));
    $other = Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $secondSupplier->id,
    ] + validQuotePayload(['price' => 200]));

    $response = $this->actingAs($client)->post(route('quotes.accept', $chosen));

    $response
        ->assertRedirect(route('requests.show', $serviceRequest))
        ->assertSessionHas('success', 'Le devis est accepté. Vous pouvez maintenant échanger avec le fournisseur.');

    expect($chosen->refresh()->status)->toBe(Quote::STATUS_ACCEPTED)
        ->and($other->refresh()->status)->toBe(Quote::STATUS_DECLINED)
        ->and($serviceRequest->refresh()->status)->toBe(ServiceRequest::STATUS_ACCEPTED)
        ->and($serviceRequest->supplier_id)->toBe($firstSupplier->id);

    $this->assertDatabaseHas('conversations', [
        'request_id' => $serviceRequest->id,
        'client_id' => $client->id,
        'supplier_id' => $firstSupplier->id,
    ]);
    $this->assertDatabaseHas('request_status_histories', [
        'request_id' => $serviceRequest->id,
        'to_status' => ServiceRequest::STATUS_ACCEPTED,
    ]);
});

it('forbids another client from accepting a quote', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    $quote = Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ] + validQuotePayload());

    $this->actingAs(User::factory()->client()->create())
        ->post(route('quotes.accept', $quote))
        ->assertForbidden();
});

it('lets the client decline a quote', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();
    $quote = Quote::query()->create([
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ] + validQuotePayload());

    $this->actingAs($client)->post(route('quotes.decline', $quote))->assertRedirect();

    expect($quote->refresh()->status)->toBe(Quote::STATUS_DECLINED);
});

it('hides competing quotes from an invited supplier', function () {
    $client = User::factory()->client()->create();
    $invited = User::factory()->supplier()->create();
    $competitor = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->quoted()->create();

    foreach ([$invited, $competitor] as $supplier) {
        RequestRecipient::query()->create([
            'request_id' => $serviceRequest->id,
            'supplier_id' => $supplier->id,
        ]);
    }

    createQuoteFor($serviceRequest, $invited, 'Devis détaillé de mon entreprise');
    createQuoteFor($serviceRequest, $competitor, 'Devis confidentiel du concurrent');

    $this->actingAs($invited)->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Devis détaillé de mon entreprise')
        ->assertDontSee('Devis confidentiel du concurrent');

    $this->actingAs($client)->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Devis détaillé de mon entreprise')
        ->assertSee('Devis confidentiel du concurrent');
});
