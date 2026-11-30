<?php

use App\Models\Notification;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;

function validOfferPayload(int $categoryId, array $overrides = []): array
{
    return array_merge([
        'category_id' => $categoryId,
        'title' => 'Dépannage électrique à domicile',
        'description' => 'Intervention de dépannage et de mise en sécurité du tableau électrique.',
        'price_type' => Service::PRICE_FIXED,
        'price_amount' => 120,
        'status' => Service::STATUS_APPROVED,
    ], $overrides);
}

it('redirects guests to login on protected pages', function () {
    $this->get(route('client.dashboard'))->assertRedirect(route('login'));
    $this->get(route('supplier.dashboard'))->assertRedirect(route('login'));
    $this->get(route('services.index'))->assertRedirect(route('login'));
    $this->get(route('requests.index'))->assertRedirect(route('login'));
    $this->get(route('quotes.index'))->assertRedirect(route('login'));
    $this->get(route('conversations.index'))->assertRedirect(route('login'));
    $this->get(route('favorites.index'))->assertRedirect(route('login'));
    $this->get(route('complaints.index'))->assertRedirect(route('login'));
    $this->get(route('notifications.index'))->assertRedirect(route('login'));
});

it('returns 403 when the authenticated role cannot use a page', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $pendingSupplier = User::factory()->pendingSupplier()->create();

    $this->actingAs($client)->get(route('services.create'))->assertForbidden();
    $this->actingAs($client)->get(route('suppliers.edit'))->assertForbidden();
    $this->actingAs($supplier)->get(route('requests.create'))->assertForbidden();
    $this->actingAs($supplier)->get(route('favorites.index'))->assertForbidden();
    $this->actingAs($pendingSupplier)->post(route('services.store'), validOfferPayload(ServiceCategory::factory()->create()->id))->assertForbidden();
});

it('lets an approved supplier create a draft and submit it for validation', function () {
    $supplier = User::factory()->supplier()->create();
    $category = ServiceCategory::factory()->create();

    $response = $this->actingAs($supplier)->post(
        route('services.store'),
        validOfferPayload($category->id)
    );

    $service = Service::query()->where('title', 'Dépannage électrique à domicile')->firstOrFail();

    $response
        ->assertRedirect(route('supplier.dashboard'))
        ->assertSessionHas('success', 'Votre service est enregistré comme brouillon. Soumettez-le pour validation.');

    expect($service->supplier_id)->toBe($supplier->id)
        ->and($service->status)->toBe(Service::STATUS_DRAFT);

    $this->actingAs($supplier)->post(route('services.submit', $service))
        ->assertSessionHas('success', 'Le service a été soumis à la validation de l’administration.');

    expect($service->refresh()->status)->toBe(Service::STATUS_PENDING);
});

it('forbids another supplier from editing, submitting or deleting a service', function () {
    $owner = User::factory()->supplier()->create();
    $outsider = User::factory()->supplier()->create();
    $service = Service::factory()->for($owner, 'supplier')->create();

    $this->actingAs($outsider)->get(route('services.edit', $service))->assertForbidden();
    $this->actingAs($outsider)->patch(route('services.update', $service), validOfferPayload(ServiceCategory::factory()->create()->id))->assertForbidden();
    $this->actingAs($outsider)->post(route('services.submit', $service))->assertForbidden();
    $this->actingAs($outsider)->delete(route('services.destroy', $service))->assertForbidden();
});

it('lets a user update notifications they own only', function () {
    $client = User::factory()->client()->create();
    $notification = Notification::factory()->for($client, 'user')->create(['read_at' => null]);
    $other = Notification::factory()->create(['read_at' => null]);

    $this->actingAs($client)->patch(route('notifications.update', $notification))
        ->assertSessionHas('success', 'Notification marquée comme lue.');
    $this->actingAs($client)->patch(route('notifications.update', $other))->assertForbidden();

    expect($notification->refresh()->read_at)->not->toBeNull()
        ->and($other->refresh()->read_at)->toBeNull();

    $this->actingAs($client)->post(route('notifications.mark-all'));
    expect(Notification::query()->where('user_id', $client->id)->whereNull('read_at')->count())->toBe(0);
});

it('sends a material update of an approved service back to moderation', function () {
    $supplier = User::factory()->supplier()->create();
    $category = ServiceCategory::factory()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service public avant modification',
    ]);

    $this->actingAs($supplier)->patch(
        route('services.update', $service),
        validOfferPayload($category->id, ['title' => 'Service public après modification'])
    )->assertSessionHas('success', 'Le service a été mis à jour et soumis à une nouvelle validation.');

    expect($service->refresh()->status)->toBe(Service::STATUS_PENDING);

    $this->get(route('catalog.index'))
        ->assertDontSee('Service public après modification');
});

it('rejects writes while the site is in read-only mode', function () {
    config()->set('site.read_only', true);

    $client = User::factory()->client()->create();
    $category = ServiceCategory::factory()->create();

    $this->actingAs($client)->post(route('requests.store'), [
        'category_id' => $category->id,
        'title' => 'Demande bloquée en lecture seule',
        'description' => 'Cette demande ne doit pas être enregistrée pendant la maintenance.',
    ])->assertStatus(503);

    expect(ServiceRequest::query()->count())->toBe(0);
});
