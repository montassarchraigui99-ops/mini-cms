<?php

use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function validMessagePayload(array $overrides = []): array
{
    return array_merge([
        'body' => 'Bonjour, je confirme mon intervention pour demain matin.',
    ], $overrides);
}

it('redirects guests away from conversations', function () {
    $conversation = Conversation::factory()->create();

    $this->get(route('conversations.index'))->assertRedirect(route('login'));
    $this->get(route('conversations.show', $conversation))->assertRedirect(route('login'));
    $this->post(route('conversations.store', $conversation), [])->assertRedirect(route('login'));
});

it('allows only the client and supplier of a conversation to read it', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->create(['supplier_id' => $supplier->id]);
    $conversation = Conversation::factory()
        ->for($request, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create();

    $this->actingAs($client)->get(route('conversations.show', $conversation))->assertOk();
    $this->actingAs($supplier)->get(route('conversations.show', $conversation))->assertOk();
    $this->actingAs(User::factory()->client()->create())
        ->get(route('conversations.show', $conversation))
        ->assertForbidden();
});

it('lets a participant send a message visible to the other participant', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->create(['supplier_id' => $supplier->id]);
    $conversation = Conversation::factory()
        ->for($request, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create();

    $response = $this->actingAs($client)->post(
        route('conversations.store', $conversation),
        validMessagePayload()
    );

    $response
        ->assertRedirect(route('conversations.show', $conversation))
        ->assertSessionHas('success', 'Votre message a été envoyé.');

    $this->assertDatabaseHas('chat_messages', [
        'conversation_id' => $conversation->id,
        'sender_id' => $client->id,
        'body' => 'Bonjour, je confirme mon intervention pour demain matin.',
    ]);

    $this->actingAs($supplier)
        ->get(route('conversations.show', $conversation))
        ->assertOk()
        ->assertSee('Bonjour, je confirme mon intervention pour demain matin.');
});

it('forbids an outsider from sending a message', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $conversation = Conversation::factory()
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create();
    $outsider = User::factory()->client()->create();

    $this->actingAs($outsider)->post(
        route('conversations.store', $conversation),
        validMessagePayload()
    )->assertForbidden();

    expect($conversation->messages()->count())->toBe(0);
});

it('validates the message body and attachment', function () {
    $client = User::factory()->client()->create();
    $conversation = Conversation::factory()->for($client, 'client')->create();

    $this->actingAs($client)->post(route('conversations.store', $conversation), [])
        ->assertSessionHasErrors([
            'body' => 'Le champ message est obligatoire.',
        ]);

    $this->actingAs($client)->post(route('conversations.store', $conversation), [
        'body' => 'Message valide avec pièce jointe invalide.',
        'attachment' => UploadedFile::fake()->createWithContent('fichier.txt', 'non autorisé'),
    ])->assertSessionHasErrors('attachment');
});

it('shows the latest message of every conversation in the inbox', function () {
    $client = User::factory()->client()->create();
    $firstSupplier = User::factory()->supplier()->create(['name' => 'Premier artisan']);
    $secondSupplier = User::factory()->supplier()->create(['name' => 'Second artisan']);

    $first = Conversation::factory()->for($client, 'client')->for($firstSupplier, 'supplier')->create();
    $second = Conversation::factory()->for($client, 'client')->for($secondSupplier, 'supplier')->create();

    ChatMessage::query()->create([
        'conversation_id' => $first->id,
        'sender_id' => $client->id,
        'body' => 'Dernier message de la première conversation.',
    ]);
    ChatMessage::query()->create([
        'conversation_id' => $second->id,
        'sender_id' => $client->id,
        'body' => 'Dernier message de la seconde conversation.',
    ]);

    $this->actingAs($client)->get(route('conversations.index'))
        ->assertOk()
        ->assertSee('Dernier message de la première conversation.')
        ->assertSee('Dernier message de la seconde conversation.');
});
