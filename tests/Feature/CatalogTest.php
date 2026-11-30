<?php

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;

it('lists only approved services from verified active suppliers', function () {
    $category = ServiceCategory::factory()->create();

    $supplier = User::factory()->supplier()->create();
    $visible = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Dépannage plomberie visible',
    ]);

    $pending = Service::factory()->pending()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Service en attente masque',
    ]);
    $suspended = Service::factory()->suspended()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Service suspendu masque',
    ]);

    $pendingSupplier = User::factory()->pendingSupplier()->create();
    $pendingSupplierService = Service::factory()->approved()->for($pendingSupplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Service fournisseur en attente masque',
    ]);

    $suspendedSupplier = User::factory()->suspendedSupplier()->create();
    $suspendedSupplierService = Service::factory()->approved()->for($suspendedSupplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Service fournisseur suspendu masque',
    ]);

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertSee($visible->title)
        ->assertDontSee($pending->title)
        ->assertDontSee($suspended->title)
        ->assertDontSee($pendingSupplierService->title)
        ->assertDontSee($suspendedSupplierService->title);
});

it('filters and sorts the public catalog', function () {
    $category = ServiceCategory::factory()->create();
    $otherCategory = ServiceCategory::factory()->create();
    $supplier = User::factory()->supplier()->create();

    $plumbing = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $category->id,
        'title' => 'Reparation fuite salle de bain',
        'price_amount' => 50,
    ]);
    $mechanics = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'category_id' => $otherCategory->id,
        'title' => 'Revision voiture a domicile',
        'price_amount' => 200,
    ]);

    $this->get(route('catalog.index', ['q' => 'fuite']))
        ->assertOk()
        ->assertSee($plumbing->title)
        ->assertDontSee($mechanics->title);

    $this->get(route('catalog.index', ['category' => $category->slug]))
        ->assertOk()
        ->assertSee($plumbing->title)
        ->assertDontSee($mechanics->title);

    $this->get(route('catalog.index', ['sort' => 'price']))
        ->assertOk()
        ->assertSeeInOrder([$plumbing->title, $mechanics->title]);
});

it('hides an unapproved service detail from visitors', function () {
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->pending()->for($supplier, 'supplier')->create();

    $this->get(route('catalog.service', $service->slug))->assertNotFound();
});

it('allows the owner and an administrator to preview an unapproved service', function () {
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->pending()->for($supplier, 'supplier')->create(['title' => 'Aperçu brouillon']);

    $this->actingAs($supplier)
        ->get(route('catalog.service', $service->slug))
        ->assertOk()
        ->assertSee('Aperçu brouillon');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('catalog.service', $service->slug))
        ->assertOk();
});

it('hides supplier profiles that are not publicly visible', function () {
    $pendingSupplier = User::factory()->pendingSupplier()->create();
    $suspendedSupplier = User::factory()->suspendedSupplier()->create();

    $this->get(route('suppliers.show', $pendingSupplier))->assertNotFound();
    $this->get(route('suppliers.show', $suspendedSupplier))->assertNotFound();
});

it('shows an approved supplier without publishing GPS coordinates', function () {
    $supplier = User::factory()->supplier()->create([
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
    ]);

    $this->get(route('suppliers.show', $supplier))
        ->assertOk()
        ->assertSee('Tunis Centre')
        ->assertDontSee('36.8065')
        ->assertDontSee('10.1815');
});

it('escapes user provided service content in the catalog', function () {
    $supplier = User::factory()->supplier()->create();
    Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => '<script>alert("xss")</script> Nettoyage',
    ]);

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSee('&lt;script&gt;', false);
});
