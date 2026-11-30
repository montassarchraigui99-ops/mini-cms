<?php

use App\Models\Complaint;
use App\Models\ServiceRequest;
use App\Models\User;

function validComplaintPayload(array $overrides = []): array
{
    return array_merge([
        'subject' => 'Retard constaté sur une intervention',
        'description' => 'Le fournisseur est intervenu avec deux jours de retard sans prévenir.',
    ], $overrides);
}

it('redirects guests away from complaint pages', function () {
    $complaint = Complaint::factory()->create();

    $this->get(route('complaints.index'))->assertRedirect(route('login'));
    $this->get(route('complaints.create'))->assertRedirect(route('login'));
    $this->post(route('complaints.store'), [])->assertRedirect(route('login'));
    $this->get(route('complaints.show', $complaint))->assertRedirect(route('login'));
});

it('forbids a supplier from opening the complaint form', function () {
    $this->actingAs(User::factory()->supplier()->create())
        ->get(route('complaints.create'))
        ->assertForbidden();
});

it('lets a client submit a complaint about their own request', function () {
    $client = User::factory()->client()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->create();

    $response = $this->actingAs($client)->post(
        route('complaints.store'),
        validComplaintPayload(['request_id' => $request->id])
    );

    $complaint = Complaint::query()->firstOrFail();

    $response
        ->assertRedirect(route('complaints.index'))
        ->assertSessionHas('success', 'Votre réclamation a été transmise à l’administration.');

    expect($complaint->client_id)->toBe($client->id)
        ->and($complaint->request_id)->toBe($request->id)
        ->and($complaint->status)->toBe(Complaint::STATUS_RECEIVED);
});

it('refuses a complaint about another client request', function () {
    $client = User::factory()->client()->create();
    $request = ServiceRequest::factory()->create();

    $this->actingAs($client)->post(
        route('complaints.store'),
        validComplaintPayload(['request_id' => $request->id])
    )->assertSessionHasErrors([
        'request_id' => 'Vous ne pouvez réclamer que sur vos propres demandes.',
    ]);

    expect(Complaint::query()->count())->toBe(0);
});

it('validates complaint fields in French', function () {
    $client = User::factory()->client()->create();

    $this->actingAs($client)->post(route('complaints.store'), [])
        ->assertSessionHasErrors([
            'subject' => 'Le champ objet est obligatoire.',
            'description' => 'Le champ description est obligatoire.',
        ]);
});

it('lets a client see only their own complaints', function () {
    $client = User::factory()->client()->create();
    $own = Complaint::factory()->for($client, 'client')->create(['subject' => 'Ma réclamation privée']);
    $other = Complaint::factory()->create(['subject' => 'Réclamation d’un autre client']);

    $this->actingAs($client)->get(route('complaints.index'))
        ->assertOk()
        ->assertSee('Ma réclamation privée')
        ->assertDontSee('Réclamation d’un autre client');

    $this->actingAs($client)->get(route('complaints.show', $own))->assertOk();
    $this->actingAs($client)->get(route('complaints.show', $other))->assertForbidden();
});
