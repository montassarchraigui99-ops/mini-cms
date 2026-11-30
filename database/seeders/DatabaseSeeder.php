<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\Complaint;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\PortfolioItem;
use App\Models\Quote;
use App\Models\RequestRecipient;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\SupplierProfile;
use App\Models\SupplierSanction;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with ServiceHub demonstration data.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin ServiceHub',
                'first_name' => 'Admin',
                'last_name' => 'ServiceHub',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'account_status' => User::STATUS_ACTIVE,
                'gdpr_consent_at' => now(),
            ]
        );

        $client = User::firstOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'Client Démo',
                'first_name' => 'Client',
                'last_name' => 'Démo',
                'password' => $password,
                'phone' => '0612345678',
                'governorate' => 'Tunis',
                'city' => 'Tunis Centre',
                'role' => User::ROLE_CLIENT,
                'account_status' => User::STATUS_ACTIVE,
                'gdpr_consent_at' => now(),
            ]
        );

        $supplier = User::firstOrCreate(
            ['email' => 'fournisseur@example.com'],
            [
                'name' => 'Atelier Pro',
                'first_name' => 'Karim',
                'last_name' => 'Benali',
                'password' => $password,
                'phone' => '0623456789',
                'governorate' => 'Tunis',
                'city' => 'Tunis Centre',
                'role' => User::ROLE_SUPPLIER,
                'account_status' => User::STATUS_ACTIVE,
                'gdpr_consent_at' => now(),
            ]
        );

        $pendingSupplier = User::firstOrCreate(
            ['email' => 'fournisseur-attente@example.com'],
            [
                'name' => 'Nouveau Pro',
                'first_name' => 'Sofia',
                'last_name' => 'Trabelsi',
                'password' => $password,
                'role' => User::ROLE_SUPPLIER,
                'account_status' => User::STATUS_ACTIVE,
                'gdpr_consent_at' => now(),
            ]
        );

        $localSupplier = User::firstOrCreate(
            ['email' => 'services-plus@example.com'],
            [
                'name' => 'Services Plus',
                'first_name' => 'Amina',
                'last_name' => 'Mansour',
                'password' => $password,
                'phone' => '0654321987',
                'governorate' => 'Tunis',
                'city' => 'Le Bardo',
                'role' => User::ROLE_SUPPLIER,
                'account_status' => User::STATUS_ACTIVE,
                'gdpr_consent_at' => now(),
            ]
        );

        SupplierProfile::firstOrCreate(
            ['user_id' => $supplier->id],
            [
                'business_name' => 'Atelier Pro Plomberie',
                'description' => 'Interventions de plomberie à domicile dans le grand Tunis.',
                'phone' => '0623456789',
                'verification_status' => SupplierProfile::STATUS_APPROVED,
                'account_status' => SupplierProfile::STATUS_ACTIVE,
                'is_verified' => true,
            ]
        );

        SupplierProfile::firstOrCreate(
            ['user_id' => $pendingSupplier->id],
            [
                'business_name' => 'Nouveau Pro Services',
                'description' => 'Candidature en attente de validation.',
                'verification_status' => SupplierProfile::STATUS_PENDING,
                'account_status' => SupplierProfile::STATUS_ACTIVE,
            ]
        );

        SupplierProfile::firstOrCreate(
            ['user_id' => $localSupplier->id],
            [
                'business_name' => 'Services Plus Multi-Métiers',
                'description' => 'Équipe vérifiée pour le ménage, le déménagement, l’électricité et le jardinage.',
                'phone' => '0654321987',
                'verification_status' => SupplierProfile::STATUS_APPROVED,
                'account_status' => SupplierProfile::STATUS_ACTIVE,
                'is_verified' => true,
            ]
        );

        SupplierServiceArea::firstOrCreate(
            ['supplier_id' => $supplier->id, 'governorate' => 'Tunis', 'city' => 'Tunis Centre'],
            [
                'zone' => 'Centre-ville et environs',
                'radius_km' => 20,
                'latitude' => 36.8065,
                'longitude' => 10.1815,
            ]
        );

        SupplierServiceArea::firstOrCreate(
            ['supplier_id' => $localSupplier->id, 'governorate' => 'Tunis', 'city' => 'Le Bardo'],
            [
                'zone' => 'Le Bardo et agglomération',
                'radius_km' => 25,
                'latitude' => 36.8059,
                'longitude' => 10.1789,
            ]
        );

        SupplierServiceArea::firstOrCreate(
            ['supplier_id' => $localSupplier->id, 'governorate' => 'Sfax', 'city' => 'Sfax'],
            [
                'zone' => 'Sfax ville',
                'radius_km' => 20,
                'latitude' => 34.7406,
                'longitude' => 10.7603,
            ]
        );

        $categories = collect([
            'Plomberie' => 'Dépannage, installation et entretien des réseaux d’eau.',
            'Mécanique' => 'Réparation et entretien de véhicules à domicile ou au garage.',
            'Électricité' => 'Mise en conformité, dépannage et installation électrique.',
            'Ménage' => 'Nettoyage et entretien des logements et bureaux.',
            'Déménagement' => 'Transport, chargement et déchargement de biens.',
            'Jardinage' => 'Entretien des espaces verts, taille et plantation.',
        ])->map(fn (string $description, string $name): ServiceCategory => ServiceCategory::firstOrCreate(
            ['name' => $name],
            ['slug' => Str::slug($name), 'description' => $description, 'is_active' => true]
        ));

        $supplier->supplierCategories()->sync($categories->pluck('id')->all());
        $pendingSupplier->supplierCategories()->sync([$categories['Plomberie']->id]);
        $localSupplier->supplierCategories()->sync([
            $categories['Ménage']->id,
            $categories['Électricité']->id,
            $categories['Déménagement']->id,
            $categories['Jardinage']->id,
        ]);

        Service::firstOrCreate(
            ['slug' => 'depannage-plomberie-tunis'],
            [
                'supplier_id' => $supplier->id,
                'category_id' => $categories['Plomberie']->id,
                'title' => 'Dépannage plomberie à Tunis',
                'description' => 'Intervention rapide pour fuites, robinetterie et chauffe-eau.',
                'price_amount' => 120,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'revision-mecanique-domicile'],
            [
                'supplier_id' => $supplier->id,
                'category_id' => $categories['Mécanique']->id,
                'title' => 'Révision mécanique à domicile',
                'description' => 'Diagnostic et révision légère à votre domicile ou au garage.',
                'price_amount' => null,
                'price_type' => Service::PRICE_QUOTE,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'mise-en-conformite-electrique'],
            [
                'supplier_id' => $supplier->id,
                'category_id' => $categories['Électricité']->id,
                'title' => 'Mise en conformité électrique',
                'description' => 'Service soumis à validation avant publication.',
                'price_amount' => 250,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_PENDING,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'nettoyage-bureaux-tunis'],
            [
                'supplier_id' => $localSupplier->id,
                'category_id' => $categories['Ménage']->id,
                'title' => 'Nettoyage de bureaux à Tunis',
                'description' => 'Nettoyage complet de locaux professionnels, horaires flexibles.',
                'price_amount' => 75,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'demenagement-appartement-tunis'],
            [
                'supplier_id' => $localSupplier->id,
                'category_id' => $categories['Déménagement']->id,
                'title' => 'Déménagement d’appartement au Bardo',
                'description' => 'Chargement, transport et déchargement avec équipe et véhicule adapté.',
                'price_amount' => 250,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'installation-luminaire-led-tunis'],
            [
                'supplier_id' => $localSupplier->id,
                'category_id' => $categories['Électricité']->id,
                'title' => 'Installation de luminaires LED',
                'description' => 'Pose de luminaires et remplacement d’anciennes ampoules en toute sécurité.',
                'price_amount' => 180,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        Service::firstOrCreate(
            ['slug' => 'taille-haies-jardin-sfax'],
            [
                'supplier_id' => $localSupplier->id,
                'category_id' => $categories['Jardinage']->id,
                'title' => 'Taille de haies à Sfax',
                'description' => 'Taille, nettoyage et évacuation des déchets verts pour jardins et cours.',
                'price_amount' => 60,
                'price_type' => Service::PRICE_FIXED,
                'status' => Service::STATUS_APPROVED,
            ]
        );

        $plomberie = $categories['Plomberie'];
        $service = Service::query()->where('slug', 'depannage-plomberie-tunis')->firstOrFail();

        $request = ServiceRequest::firstOrCreate(
            ['title' => 'Fuite d’eau dans la salle de bain'],
            [
                'client_id' => $client->id,
                'supplier_id' => $supplier->id,
                'service_id' => $service->id,
                'category_id' => $plomberie->id,
                'description' => 'Fuite continue sous le lavabo, intervention souhaitée cette semaine.',
                'desired_date' => today()->addDays(2),
                'status' => ServiceRequest::STATUS_COMPLETED,
            ]
        );

        RequestRecipient::firstOrCreate([
            'request_id' => $request->id,
            'supplier_id' => $supplier->id,
        ], ['response_status' => RequestRecipient::RESPONSE_RESPONDED]);

        Quote::firstOrCreate([
            'request_id' => $request->id,
            'supplier_id' => $supplier->id,
        ], [
            'price' => 140,
            'description' => 'Remplacement du flexible et vérification de l’étanchéité.',
            'duration_days' => 1,
            'available_from' => today()->addDay(),
            'valid_until' => today()->addDays(7),
            'status' => Quote::STATUS_ACCEPTED,
        ]);

        $conversation = Conversation::firstOrCreate([
            'request_id' => $request->id,
        ], [
            'client_id' => $client->id,
            'supplier_id' => $supplier->id,
        ]);

        ChatMessage::firstOrCreate([
            'conversation_id' => $conversation->id,
            'body' => 'Bonjour, la fuite est toujours active ce matin.',
        ], ['sender_id' => $client->id]);

        Review::firstOrCreate([
            'request_id' => $request->id,
        ], [
            'client_id' => $client->id,
            'supplier_id' => $supplier->id,
            'service_id' => $service->id,
            'rating' => 5,
            'comment' => 'Intervention propre et ponctuelle, je recommande.',
            'moderation_status' => Review::STATUS_PUBLISHED,
        ]);

        Favorite::firstOrCreate([
            'client_id' => $client->id,
            'supplier_id' => $supplier->id,
        ]);

        Notification::firstOrCreate([
            'user_id' => $client->id,
            'message' => 'Votre prestation est terminée. Vous pouvez publier un avis.',
        ], ['type' => 'request_status']);

        Complaint::firstOrCreate([
            'client_id' => $client->id,
            'subject' => 'Question sur une intervention',
        ], [
            'request_id' => $request->id,
            'description' => 'Demande de précision sur le délai d’intervention.',
            'status' => Complaint::STATUS_RECEIVED,
        ]);

        PortfolioItem::firstOrCreate([
            'supplier_id' => $supplier->id,
            'title' => 'Réseau de salle de bain rénové',
        ], ['description' => 'Remplacement complet de la robinetterie et des canalisations apparentes.']);

        SupplierSanction::firstOrCreate([
            'supplier_id' => $supplier->id,
            'admin_id' => $admin->id,
            'sanction_type' => SupplierSanction::TYPE_WARNING,
            'reason' => 'Rappel à la règle de publication des photos.',
        ], [
            'start_date' => today()->subDays(10),
            'status' => 'ended',
        ]);

        SupplierProfile::query()->where('user_id', $supplier->id)->update([
            'rating_avg' => 5,
            'reviews_count' => 1,
        ]);
    }
}
