<?php

use App\Models\Complaint;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\PortfolioItem;
use App\Models\Quote;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds the complete ServiceHub demonstration dataset', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $client = User::query()->where('email', 'client@example.com')->firstOrFail();
    $supplier = User::query()->where('email', 'fournisseur@example.com')->firstOrFail();
    $pendingSupplier = User::query()->where('email', 'fournisseur-attente@example.com')->firstOrFail();

    expect($admin->role)->toBe(User::ROLE_ADMIN)
        ->and($client->role)->toBe(User::ROLE_CLIENT)
        ->and($supplier->role)->toBe(User::ROLE_SUPPLIER)
        ->and($pendingSupplier->role)->toBe(User::ROLE_SUPPLIER)
        ->and(Hash::check('password', $admin->password))->toBeTrue();

    expect($supplier->supplierProfile()->firstOrFail()->verification_status)->toBe(SupplierProfile::STATUS_APPROVED)
        ->and($pendingSupplier->supplierProfile()->firstOrFail()->verification_status)->toBe(SupplierProfile::STATUS_PENDING);

    $this->assertDatabaseHas('services', [
        'slug' => 'depannage-plomberie-tunis',
        'status' => Service::STATUS_APPROVED,
    ]);
    $this->assertDatabaseHas('services', [
        'slug' => 'revision-mecanique-domicile',
        'status' => Service::STATUS_APPROVED,
    ]);
    $this->assertDatabaseHas('services', [
        'slug' => 'mise-en-conformite-electrique',
        'status' => Service::STATUS_PENDING,
    ]);

    foreach ([
        'nettoyage-bureaux-tunis',
        'demenagement-appartement-tunis',
        'installation-luminaire-led-tunis',
        'taille-haies-jardin-sfax',
    ] as $slug) {
        $this->assertDatabaseHas('services', [
            'slug' => $slug,
            'status' => Service::STATUS_APPROVED,
        ]);
    }

    $this->assertDatabaseHas('supplier_service_areas', [
        'supplier_id' => $supplier->id,
        'governorate' => 'Tunis',
        'city' => 'Tunis Centre',
    ]);
    $this->assertDatabaseHas('service_requests', ['client_id' => $client->id, 'status' => ServiceRequest::STATUS_COMPLETED]);
    $this->assertDatabaseHas('quotes', ['status' => Quote::STATUS_ACCEPTED]);
    $this->assertDatabaseHas('conversations', ['client_id' => $client->id, 'supplier_id' => $supplier->id]);
    $this->assertDatabaseHas('reviews', ['moderation_status' => Review::STATUS_PUBLISHED]);
    $this->assertDatabaseHas('favorites', ['client_id' => $client->id, 'supplier_id' => $supplier->id]);
    $this->assertDatabaseHas('complaints', ['client_id' => $client->id, 'status' => Complaint::STATUS_RECEIVED]);
    $this->assertDatabaseHas('portfolio_items', ['supplier_id' => $supplier->id]);
    $this->assertDatabaseHas('supplier_sanctions', ['supplier_id' => $supplier->id]);
    $this->assertDatabaseHas('notifications', ['user_id' => $client->id]);

    expect(ServiceCategory::query()->active()->count())->toBe(6)
        ->and(Service::query()->where('slug', 'nettoyage-bureaux-tunis')->firstOrFail()->priceLabel())->toBe('75,00 DT')
        ->and($supplier->supplierProfile()->firstOrFail()->reviews_count)->toBe(1);
});

it('can be run twice without duplicating demonstration data', function () {
    $this->seed(DatabaseSeeder::class);

    $models = [
        User::class,
        SupplierProfile::class,
        SupplierServiceArea::class,
        ServiceCategory::class,
        Service::class,
        ServiceRequest::class,
        Quote::class,
        Conversation::class,
        Review::class,
        Favorite::class,
        Complaint::class,
        PortfolioItem::class,
        SupplierSanction::class,
        Notification::class,
    ];

    $before = collect($models)->map(fn (string $model): int => $model::query()->count());

    $this->seed(DatabaseSeeder::class);

    $after = collect($models)->map(fn (string $model): int => $model::query()->count());

    expect($after->all())->toBe($before->all());
});
