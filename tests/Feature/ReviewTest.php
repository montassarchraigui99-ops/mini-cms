<?php

use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;

function validReviewPayload(array $overrides = []): array
{
    return array_merge([
        'rating' => 5,
        'comment' => 'Intervention propre, rapide et conforme à la demande.',
    ], $overrides);
}

it('redirects guests away from review pages', function () {
    $request = ServiceRequest::factory()->create();

    $this->get(route('reviews.create', $request))->assertRedirect(route('login'));
    $this->post(route('reviews.store', $request), [])->assertRedirect(route('login'));
});

it('forbids a supplier or another client from publishing a review', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);

    $this->actingAs(User::factory()->client()->create())
        ->get(route('reviews.create', $request))
        ->assertForbidden();

    $this->actingAs($supplier)
        ->post(route('reviews.store', $request), validReviewPayload())
        ->assertForbidden();

    expect(Review::query()->count())->toBe(0);
});

it('forbids a review while the service is not completed', function (string $status) {
    $client = User::factory()->client()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->create(['status' => $status]);

    $this->actingAs($client)->get(route('reviews.create', $request))->assertForbidden();
})->with([
    ServiceRequest::STATUS_PENDING,
    ServiceRequest::STATUS_QUOTED,
    ServiceRequest::STATUS_ACCEPTED,
    ServiceRequest::STATUS_IN_PROGRESS,
]);

it('publishes one review for a completed request and refreshes supplier stats', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);

    $response = $this->actingAs($client)->post(
        route('reviews.store', $request),
        validReviewPayload()
    );

    $review = Review::query()->firstOrFail();
    $profile = $supplier->supplierProfile()->firstOrFail();

    $response
        ->assertRedirect(route('requests.show', $request))
        ->assertSessionHas('success', 'Merci, votre avis a été publié.');

    expect($review->request_id)->toBe($request->id)
        ->and($review->client_id)->toBe($client->id)
        ->and($review->supplier_id)->toBe($supplier->id)
        ->and($review->rating)->toBe(5)
        ->and($review->moderation_status)->toBe(Review::STATUS_PUBLISHED)
        ->and((float) $profile->rating_avg)->toBe(5.0)
        ->and($profile->reviews_count)->toBe(1);
});

it('refuses a second review for the same completed request', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);

    Review::factory()
        ->for($request, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create(['comment' => 'Premier avis sur la prestation.']);

    $this->actingAs($client)->post(route('reviews.store', $request), validReviewPayload())
        ->assertForbidden();

    expect(Review::query()->count())->toBe(1);
});

it('validates review fields with French messages', function () {
    $client = User::factory()->client()->create();
    $request = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => User::factory()->supplier()->create()->id,
    ]);

    $this->actingAs($client)->post(route('reviews.store', $request), [])
        ->assertSessionHasErrors([
            'rating' => 'Le champ note est obligatoire.',
            'comment' => 'Le champ commentaire est obligatoire.',
        ]);
});

it('shows only published reviews on public service and supplier pages', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create(['name' => 'Atelier Avis']);
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service avec avis public',
    ]);

    $publishedRequest = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
        'service_id' => $service->id,
    ]);
    $hiddenRequest = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
        'service_id' => $service->id,
    ]);

    Review::factory()
        ->for($publishedRequest, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->for($service, 'service')
        ->create(['comment' => 'Avis publié visible', 'rating' => 5]);

    Review::factory()
        ->for($hiddenRequest, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->for($service, 'service')
        ->hidden()
        ->create(['comment' => 'Avis masqué invisible', 'rating' => 1]);

    $this->get(route('catalog.service', $service->slug))
        ->assertOk()
        ->assertSee('Avis publié visible')
        ->assertDontSee('Avis masqué invisible');

    $this->get(route('suppliers.show', $supplier))
        ->assertOk()
        ->assertSee('Avis publié visible')
        ->assertDontSee('Avis masqué invisible');
});
