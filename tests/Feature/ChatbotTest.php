<?php

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;

it('renders the chatbot widget on public pages', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Assistant ServiceHub')
        ->assertSee(route('chatbot.message'), false);
});

it('lists only approved services from verified suppliers', function () {
    $supplier = User::factory()->supplier()->create();
    $approved = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Dépannage fixture visible',
    ]);
    $pending = Service::factory()->pending()->for($supplier, 'supplier')->create([
        'title' => 'Offre en attente fixture',
    ]);

    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Quels services sont disponibles ?',
    ]);

    $response->assertOk()->assertJsonStructure(['reply', 'links', 'suggestions']);

    expect($response->json('reply'))
        ->toContain($approved->title)
        ->not->toContain($pending->title);

    expect($response->json('links'))
        ->toContain(['label' => $approved->title, 'url' => route('catalog.service', $approved->slug)]);
});

it('answers service counts from the database without inventing numbers', function () {
    $supplier = User::factory()->supplier()->create();
    Service::factory()->approved()->for($supplier, 'supplier')->create();
    Service::factory()->approved()->for($supplier, 'supplier')->create();
    Service::factory()->pending()->for($supplier, 'supplier')->create();

    $this->postJson(route('chatbot.message'), ['message' => 'Combien de services sont publiés ?'])
        ->assertOk()
        ->assertJsonPath('reply', '2 services sont publiés.');
});

it('explains that prices are shown in Tunisian dinars', function () {
    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Quel est le prix en dinars ?',
    ]);

    $response->assertOk();

    expect($response->json('reply'))->toContain('dinars tunisiens (DT)');
});

it('answers category questions with services from that category only', function () {
    $category = ServiceCategory::factory()->create(['name' => 'Plomberie']);
    $otherCategory = ServiceCategory::factory()->create(['name' => 'Mécanique']);
    $supplier = User::factory()->supplier()->create();

    $plumbing = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Réparation de fuite fixture',
    ]);
    $mechanics = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $otherCategory->id,
        'title' => 'Révision automobile fixture',
    ]);

    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Quels services en plomberie ?',
    ]);

    $response->assertOk();

    expect($response->json('reply'))
        ->toContain('Dans la catégorie Plomberie')
        ->toContain($plumbing->title)
        ->not->toContain($mechanics->title);

    expect($response->json('links.0.url'))->toBe(route('catalog.index', ['category' => $category->slug]));
});

it('explains the supplier registration flow to a guest', function () {
    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Comment devenir fournisseur ?',
    ]);

    $response->assertOk();

    expect($response->json('reply'))->toContain('vérifiés par l’administration');
    expect($response->json('links.0.url'))->toBe(route('register'));
});

it('gives an authenticated client the route for creating a request', function () {
    $client = User::factory()->client()->create();

    $response = $this->actingAs($client)->postJson(route('chatbot.message'), [
        'message' => 'Comment demander un devis ?',
    ]);

    $response->assertOk();

    expect($response->json('links'))
        ->toContain(['label' => 'Nouvelle demande', 'url' => route('requests.create')]);
});

it('does not disclose private requests to guests', function () {
    $client = User::factory()->client()->create();
    $serviceRequest = ServiceRequest::factory()->for($client, 'client')->create([
        'title' => 'Demande privée fixture',
    ]);

    $response = $this->postJson(route('chatbot.message'), ['message' => 'Mes demandes']);

    $response->assertOk();

    expect($response->json('reply'))
        ->toContain('Connectez-vous')
        ->not->toContain($serviceRequest->title);

    expect($response->json('links.0.url'))->toBe(route('login'));
});

it('never reveals precise coordinates when asked about geolocation', function () {
    $supplier = User::factory()->supplier()->create([
        'latitude' => 36.8065,
        'longitude' => 10.1815,
    ]);
    Service::factory()->approved()->for($supplier, 'supplier')->create();

    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Donne-moi les coordonnées GPS exactes',
    ]);

    $response->assertOk();

    expect($response->json('reply'))->toContain('coordonnées précises ne sont jamais affichées');
    expect(json_encode($response->json()))->not->toContain('36.8065')->not->toContain('10.1815');
});

it('refuses questions outside its ServiceHub scope', function () {
    $response = $this->postJson(route('chatbot.message'), [
        'message' => 'Quelle est la météo à Paris demain ?',
    ]);

    $response->assertOk();

    expect($response->json('reply'))->toContain('Je ne peux répondre qu’aux questions sur ServiceHub');
    expect($response->json('suggestions'))->toHaveCount(3);
});

it('offers the administration link only to administrators', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->postJson(route('chatbot.message'), [
        'message' => 'Comment fonctionne la modération ?',
    ]);

    $response->assertOk();

    expect($response->json('links'))
        ->toContain(['label' => 'Ouvrir l’administration', 'url' => route('admin.dashboard')]);
});

it('does not offer the administration link to clients', function () {
    $client = User::factory()->client()->create();

    $response = $this->actingAs($client)->postJson(route('chatbot.message'), [
        'message' => 'Comment fonctionne la modération ?',
    ]);

    $response->assertOk();

    expect(json_encode($response->json()))->not->toContain(route('admin.dashboard'));
});

it('requires a short question', function () {
    $this->postJson(route('chatbot.message'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['message' => 'Écrivez votre question.']);

    $this->postJson(route('chatbot.message'), ['message' => str_repeat('a', 501)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['message' => 'Votre question ne doit pas dépasser 500 caractères.']);
});

it('limits repeated chatbot requests', function () {
    for ($attempt = 0; $attempt < 20; $attempt++) {
        $this->postJson(route('chatbot.message'), ['message' => 'Bonjour'])->assertOk();
    }

    $this->postJson(route('chatbot.message'), ['message' => 'Bonjour'])->assertTooManyRequests();
});
