<?php

use App\Models\Complaint;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\User;

function validSupplierModerationPayload(string $decision, array $overrides = []): array
{
    return array_merge([
        'decision' => $decision,
        'reason' => 'Motif administratif suffisamment précis.',
        'end_date' => today()->addDays(7)->toDateString(),
    ], $overrides);
}

it('blocks non administrators from every admin area', function () {
    $client = User::factory()->client()->create();
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->for($supplier, 'supplier')->create();
    $review = Review::factory()->create();
    $complaint = Complaint::factory()->create();
    $category = ServiceCategory::factory()->create();

    $this->actingAs($client)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($client)->get(route('admin.suppliers.index'))->assertForbidden();
    $this->actingAs($client)->post(route('admin.suppliers.moderate', $supplier), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs($client)->post(route('admin.sanctions.store', $supplier), ['sanction_type' => SupplierSanction::TYPE_WARNING])->assertForbidden();
    $this->actingAs($client)->get(route('admin.services.index'))->assertForbidden();
    $this->actingAs($client)->post(route('admin.services.moderate', $service), ['decision' => 'approved'])->assertForbidden();
    $this->actingAs($client)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($client)->post(route('admin.categories.store'), ['name' => 'Jardinage'])->assertForbidden();
    $this->actingAs($client)->delete(route('admin.categories.destroy', $category))->assertForbidden();
    $this->actingAs($client)->get(route('admin.complaints.index'))->assertForbidden();
    $this->actingAs($client)->patch(route('admin.complaints.update', $complaint), ['status' => Complaint::STATUS_RESOLVED])->assertForbidden();
    $this->actingAs($client)->get(route('admin.reviews.index'))->assertForbidden();
    $this->actingAs($client)->post(route('admin.reviews.hide', $review))->assertForbidden();
});

it('gives administrators access to their dashboard', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Tableau de bord administrateur');
});

it('approves a pending supplier and makes their services public', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->pendingSupplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service rendu public après validation',
    ]);

    $this->actingAs($admin)->post(
        route('admin.suppliers.moderate', $supplier),
        validSupplierModerationPayload('approved')
    )->assertSessionHas('success', 'La décision a été enregistrée.');

    expect($supplier->refresh()->account_status)->toBe(User::STATUS_ACTIVE);

    $profile = $supplier->supplierProfile()->firstOrFail();

    expect($profile->verification_status)->toBe(SupplierProfile::STATUS_APPROVED)
        ->and($profile->account_status)->toBe(SupplierProfile::STATUS_ACTIVE)
        ->and($profile->is_verified)->toBeTrue();

    $this->get(route('catalog.index'))->assertSee('Service rendu public après validation');
});

it('requires a reason before rejecting or suspending a supplier', function (string $decision) {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();

    $this->actingAs($admin)->post(
        route('admin.suppliers.moderate', $supplier),
        ['decision' => $decision, 'end_date' => today()->addDays(5)->toDateString()]
    )->assertSessionHasErrors('reason');
})->with(['rejected', 'suspended', 'banned']);

it('suspends a supplier, their services and records a sanction', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();
    $service = Service::factory()->approved()->for($supplier, 'supplier')->create([
        'title' => 'Service suspendu par l’administration',
    ]);

    $this->actingAs($admin)->post(
        route('admin.suppliers.moderate', $supplier),
        validSupplierModerationPayload('suspended')
    );

    expect($supplier->supplierProfile()->firstOrFail()->account_status)->toBe(SupplierProfile::STATUS_SUSPENDED)
        ->and($service->refresh()->status)->toBe(Service::STATUS_SUSPENDED);

    $this->assertDatabaseHas('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'admin_id' => $admin->id,
        'sanction_type' => SupplierSanction::TYPE_SUSPENSION,
    ]);

    $this->get(route('catalog.index'))->assertDontSee('Service suspendu par l’administration');
});

it('bans a supplier and revokes their access', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();

    $this->actingAs($admin)->post(
        route('admin.suppliers.moderate', $supplier),
        validSupplierModerationPayload('banned')
    );

    expect($supplier->refresh()->account_status)->toBe(User::STATUS_BANNED)
        ->and($supplier->supplierProfile()->firstOrFail()->account_status)->toBe(SupplierProfile::STATUS_BANNED);

    $this->actingAs($supplier)->get(route('supplier.dashboard'))->assertRedirect(route('login'));
});

it('reactivates a suspended supplier and ends previous sanctions', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->suspendedSupplier()->create();
    SupplierSanction::factory()->for($supplier, 'supplier')->create();

    $this->actingAs($admin)->post(
        route('admin.suppliers.moderate', $supplier),
        validSupplierModerationPayload('reactivated')
    );

    $profile = $supplier->supplierProfile()->firstOrFail();

    expect($supplier->refresh()->account_status)->toBe(User::STATUS_ACTIVE)
        ->and($profile->verification_status)->toBe(SupplierProfile::STATUS_APPROVED)
        ->and($profile->account_status)->toBe(SupplierProfile::STATUS_ACTIVE)
        ->and($profile->is_verified)->toBeTrue();

    $this->assertDatabaseHas('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'sanction_type' => SupplierSanction::TYPE_REACTIVATION,
    ]);
    $this->assertDatabaseMissing('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'status' => 'active',
    ]);
});

it('applies a warning sanction through the dedicated admin tool', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();

    $this->actingAs($admin)->post(route('admin.sanctions.store', $supplier), [
        'sanction_type' => SupplierSanction::TYPE_WARNING,
        'reason' => 'Avertissement pour publication non conforme.',
        'start_date' => today()->toDateString(),
    ])->assertSessionHas('success', 'La sanction a été appliquée.');

    $this->assertDatabaseHas('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'admin_id' => $admin->id,
        'sanction_type' => SupplierSanction::TYPE_WARNING,
    ]);
});

it('moderates service offers and only publishes approved ones', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->supplier()->create();
    $pending = Service::factory()->pending()->for($supplier, 'supplier')->create([
        'title' => 'Service approuvé par l’administration',
    ]);

    $this->actingAs($admin)->post(
        route('admin.services.moderate', $pending),
        ['decision' => 'approved']
    )->assertSessionHas('success', 'La décision de modération a été enregistrée.');

    expect($pending->refresh()->status)->toBe(Service::STATUS_APPROVED);

    $this->get(route('catalog.index'))->assertSee('Service approuvé par l’administration');

    $this->actingAs($admin)->post(
        route('admin.services.moderate', $pending),
        ['decision' => 'rejected', 'reason' => 'Description insuffisamment détaillée.']
    );

    expect($pending->refresh()->status)->toBe(Service::STATUS_REJECTED)
        ->and($pending->rejection_reason)->toBe('Description insuffisamment détaillée.');

    $this->get(route('catalog.index'))->assertDontSee('Service approuvé par l’administration');
});

it('requires a reason before rejecting a service', function () {
    $admin = User::factory()->admin()->create();
    $service = Service::factory()->pending()->create();

    $this->actingAs($admin)->post(
        route('admin.services.moderate', $service),
        ['decision' => 'rejected']
    )->assertSessionHasErrors('reason');
});

it('hides a review and removes it from supplier statistics', function () {
    $admin = User::factory()->admin()->create();
    $review = Review::factory()->create([
        'comment' => 'Avis signalé puis masqué par l’administration.',
        'rating' => 5,
    ]);

    $this->actingAs($admin)->post(route('admin.reviews.hide', $review))
        ->assertSessionHas('success', 'L’avis a été masqué.');

    expect($review->refresh()->moderation_status)->toBe(Review::STATUS_HIDDEN)
        ->and($review->moderated_by)->toBe($admin->id);

    $profile = $review->supplier->supplierProfile()->firstOrFail();

    expect($profile->reviews_count)->toBe(0)
        ->and((float) $profile->rating_avg)->toBe(0.0);
});

it('lets an administrator decide a complaint', function () {
    $admin = User::factory()->admin()->create();
    $complaint = Complaint::factory()->create();

    $this->actingAs($admin)->patch(route('admin.complaints.update', $complaint), [
        'status' => Complaint::STATUS_RESOLVED,
        'decision' => 'Le fournisseur a été contacté et la situation est réglée.',
    ])->assertRedirect();

    expect($complaint->refresh()->status)->toBe(Complaint::STATUS_RESOLVED)
        ->and($complaint->admin_id)->toBe($admin->id)
        ->and($complaint->decision)->toBe('Le fournisseur a été contacté et la situation est réglée.');
});

it('manages categories and protects categories already in use', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Jardinage',
        'description' => 'Entretien des espaces verts.',
        'is_active' => true,
    ])->assertRedirect(route('admin.categories.index'));

    $category = ServiceCategory::query()->where('name', 'Jardinage')->firstOrFail();

    expect($category->slug)->toBe('jardinage');

    $usedCategory = ServiceCategory::factory()->create();
    Service::factory()->create(['category_id' => $usedCategory->id]);

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $usedCategory))
        ->assertSessionHasErrors([
            'category' => 'Cette catégorie est utilisée et ne peut pas être supprimée.',
        ]);

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));
    $this->assertDatabaseMissing('service_categories', ['id' => $category->id]);
});

it('refuses to make a category its own parent', function () {
    $admin = User::factory()->admin()->create();
    $category = ServiceCategory::factory()->create();

    $this->actingAs($admin)->patch(route('admin.categories.update', $category), [
        'name' => $category->name,
        'parent_id' => $category->id,
    ])->assertSessionHasErrors('parent_id');

    expect($category->refresh()->parent_id)->toBeNull();
});

it('generates unique slugs for distinct category names', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Nettoyage']);
    $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Nettoyage !']);

    expect(ServiceCategory::query()->where('slug', 'nettoyage')->count())->toBe(1)
        ->and(ServiceCategory::query()->where('slug', 'nettoyage-2')->count())->toBe(1);
});

it('ends previous sanctions before recording a dedicated reactivation', function () {
    $admin = User::factory()->admin()->create();
    $supplier = User::factory()->suspendedSupplier()->create();
    SupplierSanction::factory()->for($supplier, 'supplier')->create();

    $this->actingAs($admin)->post(route('admin.sanctions.store', $supplier), [
        'sanction_type' => SupplierSanction::TYPE_REACTIVATION,
        'reason' => 'Le fournisseur a fourni les justificatifs demandés.',
        'start_date' => today()->toDateString(),
    ])->assertSessionHas('success', 'La sanction a été appliquée.');

    $this->assertDatabaseHas('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'sanction_type' => SupplierSanction::TYPE_REACTIVATION,
        'status' => 'ended',
    ]);
    $this->assertDatabaseMissing('supplier_sanctions', [
        'supplier_id' => $supplier->id,
        'status' => 'active',
    ]);

    expect($supplier->supplierProfile()->firstOrFail()->account_status)->toBe(SupplierProfile::STATUS_ACTIVE);
});
