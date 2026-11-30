<?php

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;

function validDemandPayload(int $categoryId, int $supplierId, array $overrides = []): array
{
    return array_merge([
        'category_id' => $categoryId,
        'title' => 'Fuite d’eau dans la salle de bain',
        'description' => 'Fuite continue sous le lavabo, intervention souhaitée cette semaine.',
        'desired_date' => today()->addDay()->toDateString(),
        'supplier_ids' => [$supplierId],
    ], $overrides);
}

it('redirects guests away from request pages', function () {
    $this->get(route('requests.create'))->assertRedirect(route('login'));
    $this->post(route('requests.store'), [])->assertRedirect(route('login'));
});

it('forbids suppliers from creating a client request', function () {
    $this->actingAs(User::factory()->supplier()->create())
        ->get(route('requests.create'))
        ->assertForbidden();
});

it('publishes a request and notifies the selected supplier', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $category = ServiceCategory::factory()->create();

    $response = $this->actingAs($client)->post(
        route('requests.store'),
        validDemandPayload($category->id, $supplier->id)
    );

    $serviceRequest = ServiceRequest::query()->where('title', 'Fuite d’eau dans la salle de bain')->firstOrFail();

    $response
        ->assertRedirect(route('requests.show', $serviceRequest))
        ->assertSessionHas('success', 'Votre demande est publiée. Vous recevrez les devis des fournisseurs.');

    expect($serviceRequest->status)->toBe(ServiceRequest::STATUS_PENDING)
        ->and($serviceRequest->client_id)->toBe($client->id);

    $this->assertDatabaseHas('request_recipients', [
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);
    $this->assertDatabaseHas('notifications', [
        'user_id' => $supplier->id,
        'type' => 'new_request',
    ]);
});

it('reports missing required request fields in French', function () {
    $client = User::factory()->client()->create();

    $this->actingAs($client)->post(route('requests.store'), [])
        ->assertSessionHasErrors([
            'category_id' => 'Le champ catégorie est obligatoire.',
            'title' => 'Le champ titre est obligatoire.',
            'description' => 'Le champ description est obligatoire.',
        ]);
});

it('requires at least one available supplier', function () {
    $client = User::factory()->client()->create();
    $category = ServiceCategory::factory()->create();
    $supplier = User::factory()->supplier()->create();
    $payload = validDemandPayload($category->id, $supplier->id);
    unset($payload['supplier_ids']);

    $this->actingAs($client)->post(route('requests.store'), $payload)
        ->assertSessionHasErrors([
            'supplier_ids' => 'Sélectionnez au moins un fournisseur disponible.',
        ]);
});

it('refuses a supplier whose account is pending verification', function () {
    $client = User::factory()->client()->create();
    $category = ServiceCategory::factory()->create();
    $pendingSupplier = User::factory()->pendingSupplier()->create();

    $payload = validDemandPayload($category->id, $pendingSupplier->id);

    $this->actingAs($client)->post(route('requests.store'), $payload)
        ->assertSessionHasErrors([
            'supplier_ids' => 'Certains fournisseurs sélectionnés ne sont pas disponibles.',
        ]);
});

it('adds the selected service supplier as a request recipient', function () {
    $client = User::factory()->client()->create();
    $category = ServiceCategory::factory()->create();
    $supplier = User::factory()->supplier()->create();
    $otherSupplier = User::factory()->supplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
    ]);

    $payload = validDemandPayload($category->id, $otherSupplier->id, ['service_id' => $service->id]);

    $this->actingAs($client)->post(route('requests.store'), $payload)->assertRedirect();

    $serviceRequest = ServiceRequest::query()->where('title', $payload['title'])->firstOrFail();

    $this->assertDatabaseHas('request_recipients', [
        'request_id' => $serviceRequest->id,
        'supplier_id' => $supplier->id,
    ]);
});

it('forbids another client from viewing a request', function () {
    $client = User::factory()->client()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();

    $this->actingAs(User::factory()->client()->create())
        ->get(route('requests.show', $serviceRequest))
        ->assertForbidden();
});

it('lets the client cancel a pending request and records the transition', function () {
    $client = User::factory()->client()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create();

    $this->actingAs($client)->post(route('requests.cancel', $serviceRequest))->assertRedirect();

    expect($serviceRequest->refresh()->status)->toBe(ServiceRequest::STATUS_CANCELLED);

    $this->assertDatabaseHas('request_status_histories', [
        'request_id' => $serviceRequest->id,
        'to_status' => ServiceRequest::STATUS_CANCELLED,
        'actor_id' => $client->id,
    ]);
});

it('renders request pages when a supplier has been retained', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $supplier->supplierProfile()->update(['business_name' => 'Artisan retenu']);
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->accepted()->create([
        'supplier_id' => $supplier->id,
    ]);
    $serviceRequest->recipients()->create(['supplier_id' => $supplier->id]);

    $this->actingAs($client)->get(route('requests.index'))->assertOk();

    $this->actingAs($client)->get(route('requests.show', $serviceRequest))
        ->assertOk()
        ->assertSee('Artisan retenu');
});

it('lets the retained supplier start and complete the service', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
        'status' => ServiceRequest::STATUS_ACCEPTED,
    ]);

    $this->actingAs($supplier)->post(route('requests.start', $serviceRequest))->assertRedirect();

    expect($serviceRequest->refresh()->status)->toBe(ServiceRequest::STATUS_IN_PROGRESS);

    $this->actingAs($supplier)->post(route('requests.complete', $serviceRequest))->assertRedirect();

    expect($serviceRequest->refresh()->status)->toBe(ServiceRequest::STATUS_COMPLETED);
});
