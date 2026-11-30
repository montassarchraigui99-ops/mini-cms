<?php

use App\Models\Complaint;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\Quote;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

it('grants administrators every moderation ability', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->for($supplier, 'supplier')->create();
    $review = Review::factory()->create();
    $complaint = Complaint::factory()->create();
    $category = ServiceCategory::factory()->create();
    $gate = Gate::forUser($admin);

    expect($gate->allows('viewAny', User::class))->toBeTrue()
        ->and($gate->allows('approve', $supplier))->toBeTrue()
        ->and($gate->allows('ban', $supplier))->toBeTrue()
        ->and($gate->allows('create', SupplierSanction::class))->toBeTrue()
        ->and($gate->allows('approve', $service))->toBeTrue()
        ->and($gate->allows('update', $category))->toBeTrue()
        ->and($gate->allows('hide', $review))->toBeTrue()
        ->and($gate->allows('update', $complaint))->toBeTrue();
});

it('refuses moderation abilities to clients and suppliers', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->for($supplier, 'supplier')->create();
    $review = Review::factory()->create();
    $complaint = Complaint::factory()->create();
    $category = ServiceCategory::factory()->create();
    $gate = Gate::forUser($client);

    expect($gate->denies('viewAny', User::class))->toBeTrue()
        ->and($gate->denies('approve', $supplier))->toBeTrue()
        ->and($gate->denies('create', SupplierSanction::class))->toBeTrue()
        ->and($gate->denies('approve', $service))->toBeTrue()
        ->and($gate->denies('update', $category))->toBeTrue()
        ->and($gate->denies('hide', $review))->toBeTrue()
        ->and($gate->denies('update', $complaint))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('create', Favorite::class))->toBeTrue();
});

it('limits service management to active owners', function () {
    $owner = User::factory()->supplier()->create();
    $outsider = User::factory()->supplier()->create();
    $pendingSupplier = User::factory()->pendingSupplier()->create();
    $service = Service::factory()->for($owner, 'supplier')->create();

    expect(Gate::forUser($owner)->allows('create', Service::class))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('update', $service))->toBeTrue()
        ->and(Gate::forUser($outsider)->denies('update', $service))->toBeTrue()
        ->and(Gate::forUser($outsider)->denies('delete', $service))->toBeTrue()
        ->and(Gate::forUser($pendingSupplier)->denies('create', Service::class))->toBeTrue()
        ->and(Gate::forUser($pendingSupplier)->denies('update', $service))->toBeTrue();
});

it('limits supplier profile and service area ownership', function () {
    $supplier = User::factory()->supplier()->create();
    $pendingSupplier = User::factory()->pendingSupplier()->create();
    $profile = $supplier->supplierProfile()->firstOrFail();
    $otherProfile = $pendingSupplier->supplierProfile()->firstOrFail();

    expect(Gate::forUser($supplier)->allows('update', $profile))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('update', $otherProfile))->toBeTrue()
        ->and(Gate::forUser($pendingSupplier)->denies('create', SupplierProfile::class))->toBeTrue();
});

it('follows the request lifecycle for participants', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $outsider = User::factory()->supplier()->create();
    $pending = ServiceRequest::factory()->for($client, 'client')->create();
    $accepted = ServiceRequest::factory()->for($client, 'client')->accepted()->create([
        'supplier_id' => $supplier->id,
    ]);
    $inProgress = ServiceRequest::factory()->for($client, 'client')->inProgress()->create([
        'supplier_id' => $supplier->id,
    ]);

    expect(Gate::forUser($client)->allows('create', ServiceRequest::class))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('create', ServiceRequest::class))->toBeTrue()
        ->and(Gate::forUser($client)->allows('view', $pending))->toBeTrue()
        ->and(Gate::forUser($outsider)->denies('view', $pending))->toBeTrue()
        ->and(Gate::forUser($client)->allows('cancel', $pending))->toBeTrue()
        ->and(Gate::forUser($client)->denies('cancel', $accepted))->toBeTrue()
        ->and(Gate::forUser($supplier)->allows('start', $accepted))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('start', $pending))->toBeTrue()
        ->and(Gate::forUser($supplier)->allows('complete', $inProgress))->toBeTrue();
});

it('restricts quotes to invited suppliers and the request owner', function () {
    $client = User::factory()->client()->create();
    $invited = User::factory()->supplier()->create();
    $outsider = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->create();
    $request->recipients()->create(['supplier_id' => $invited->id]);
    $quote = Quote::query()->create([
        'request_id' => $request->id,
        'supplier_id' => $invited->id,
        'price' => 150,
        'description' => 'Devis détaillé pour la prestation demandée.',
        'valid_until' => today()->addDays(7),
        'status' => Quote::STATUS_PENDING,
    ]);

    expect(Gate::forUser($invited)->allows('create', [Quote::class, $request]))->toBeTrue()
        ->and(Gate::forUser($outsider)->denies('create', [Quote::class, $request]))->toBeTrue()
        ->and(Gate::forUser($client)->allows('accept', $quote))->toBeTrue()
        ->and(Gate::forUser($outsider)->denies('accept', $quote))->toBeTrue()
        ->and(Gate::forUser($invited)->denies('accept', $quote))->toBeTrue();
});

it('allows one review per completed request and controls review visibility', function () {
    $client = User::factory()->client()->create();
    $otherClient = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $completed = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);
    $completedWithoutReview = ServiceRequest::factory()->completed()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);
    $pending = ServiceRequest::factory()->for($client, 'client')->create([
        'supplier_id' => $supplier->id,
    ]);
    $review = Review::factory()
        ->for($completed, 'request')
        ->for($client, 'client')
        ->for($supplier, 'supplier')
        ->create();
    $hidden = Review::factory()->hidden()->create(['client_id' => $client->id]);

    expect(Gate::forUser($client)->allows('create', [Review::class, $completedWithoutReview]))->toBeTrue()
        ->and(Gate::forUser($client)->denies('create', [Review::class, $completed]))->toBeTrue()
        ->and(Gate::forUser($client)->denies('create', [Review::class, $pending]))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('create', [Review::class, $completed]))->toBeTrue()
        ->and(Gate::forUser($client)->denies('update', $review))->toBeTrue()
        ->and(Gate::forUser($client)->allows('view', $review))->toBeTrue()
        ->and(Gate::forUser($otherClient)->denies('view', $hidden))->toBeTrue()
        ->and(Gate::forUser($client)->allows('view', $hidden))->toBeTrue();
});

it('protects favorites, complaints, conversations and notifications by owner', function () {
    $client = User::factory()->client()->create();
    $other = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $favorite = Favorite::factory()->for($client, 'client')->for($supplier, 'supplier')->create();
    $complaint = Complaint::factory()->for($client, 'client')->create();
    $conversation = Conversation::factory()->for($client, 'client')->for($supplier, 'supplier')->create();
    $notification = Notification::factory()->for($client, 'user')->create();

    expect(Gate::forUser($client)->allows('create', Favorite::class))->toBeTrue()
        ->and(Gate::forUser($client)->allows('delete', $favorite))->toBeTrue()
        ->and(Gate::forUser($other)->denies('delete', $favorite))->toBeTrue()
        ->and(Gate::forUser($client)->allows('view', $complaint))->toBeTrue()
        ->and(Gate::forUser($other)->denies('view', $complaint))->toBeTrue()
        ->and(Gate::forUser($client)->allows('create', [Complaint::class, null]))->toBeTrue()
        ->and(Gate::forUser($supplier)->denies('create', Complaint::class))->toBeTrue()
        ->and(Gate::forUser($client)->allows('view', $conversation))->toBeTrue()
        ->and(Gate::forUser($client)->allows('send', $conversation))->toBeTrue()
        ->and(Gate::forUser($other)->denies('send', $conversation))->toBeTrue()
        ->and(Gate::forUser($client)->allows('update', $notification))->toBeTrue()
        ->and(Gate::forUser($other)->denies('update', $notification))->toBeTrue();
});

it('refuses to decline a quote that has already been accepted', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $request = ServiceRequest::factory()->for($client, 'client')->accepted()->create([
        'supplier_id' => $supplier->id,
    ]);
    $quote = Quote::query()->create([
        'request_id' => $request->id,
        'supplier_id' => $supplier->id,
        'price' => 150,
        'description' => 'Devis détaillé pour la prestation demandée.',
        'valid_until' => today()->addDays(7),
        'status' => Quote::STATUS_ACCEPTED,
    ]);

    expect(Gate::forUser($client)->denies('decline', $quote))->toBeTrue();
});
