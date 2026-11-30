# ServiceHub — marketplace de services locaux

ServiceHub est une application Laravel 13 / PHP 8.5 qui met en relation des clients et des fournisseurs de services de proximité. Le catalogue public est modéré, les demandes et devis sont comparables, et la plateforme couvre la messagerie, les avis, les favoris, les réclamations et les sanctions.

L’interface est en français et responsive (Tailwind CSS 4). Les offres et les devis de la marketplace sont présentés en dinars tunisiens (DT).

## Fonctionnalités livrées

- Catalogue public filtrable par catégorie, gouvernorat, ville et géolocalisation facultative, avec repli sur la ville déclarée.
- Profils fournisseurs modérés : catégories, zones d’intervention, rayon, réalisations et coordonnées privées.
- Offres soumises à validation administrative ; seules les offres approuvées sont visibles publiquement.
- Demandes de service adressées à plusieurs fournisseurs, devis comparables et cycle de statut (`pending`, `quoted`, `accepted`, `in_progress`, `completed`, `cancelled`).
- Messagerie liée à la demande après acceptation d’un devis, avec pièces jointes.
- Avis publiés uniquement après une prestation terminée, un avis par demande, puis modération.
- Favoris clients, réclamations, notifications, sanctions et suivi administratif.
- Inscriptions publiques limitées aux rôles `client` et `fournisseur` ; aucun compte `admin` ne peut être créé depuis le formulaire.
- Comptes fournisseurs actifs avec profil en attente de vérification : ils ne peuvent pas publier d’offre avant validation administrative.
- RGPD : consentement à l’inscription, export et suppression du compte.
- Autorisation centralisée par policies et gate `access-admin`, contrôleurs, form requests et vues `@can`.
- Suite Pest couvrant les règles métier, les policies, la visibilité, la validation française et les parcours HTTP.

## Rôles et guide d’utilisation

| Rôle | Parcours principal |
|---|---|
| Visiteur | Consulter `/`, `/a-propos`, `/services` et `/fournisseurs/{supplier}`, puis s’inscrire via `/inscription`. |
| Client | Ouvrir `/espace-client`, publier une demande, comparer les devis, discuter, évaluer et ajouter des favoris. |
| Fournisseur | Compléter `/mon-profil-fournisseur`, déclarer ses zones, créer des offres dans `/mes-services` et les soumettre à validation. |
| Administrateur | Ouvrir `/admin` pour modérer fournisseurs, services, avis et réclamations, gérer les catégories et prononcer des sanctions. |

Un visiteur qui ouvre une page protégée est redirigé vers `/connexion` (302). Un utilisateur connecté sans permission reçoit une page 403. Les comptes bannis sont déconnectés automatiquement à la requête suivante.

## Routes principales

| Groupe | Routes | Droits |
|---|---|---|
| Pages publiques | `home`, `about`, `catalog.index`, `catalog.service`, `suppliers.show` | Tout le monde |
| Comptes | `register.*`, `login.*`, `logout`, `password.*`, `profile.*` | Invités ou authentifiés selon la route |
| Espaces | `client.dashboard`, `supplier.dashboard` | Client, fournisseur |
| Offres | `services.*`, `suppliers.*`, `suppliers.areas.*`, `suppliers.portfolio.*` | Fournisseur agréé |
| Demandes et devis | `requests.*`, `quotes.*`, `conversations.*`, `reviews.*` | Participants à la demande |
| Favoris et réclamations | `favorites.*`, `complaints.*`, `notifications.*` | Client ou utilisateur concerné |
| Administration | `/admin`, `/admin/fournisseurs`, `/admin/services`, `/admin/categories`, `/admin/reclamations`, `/admin/avis` | Administrateur |

La liste complète est disponible avec `php artisan route:list`.

## Prérequis

- PHP 8.5 avec Composer, ainsi que les extensions `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3` et `zip`.
- Node.js LTS et npm.
- Git.

## Installation

### Bash (Git Bash, macOS, Linux)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

### PowerShell (Windows)

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Ouvrir ensuite http://localhost:8000. Le serveur Vite n’est pas nécessaire après `npm run build`.

## Comptes de démonstration

Après `php artisan migrate:fresh --seed` :

| E-mail | Mot de passe | Rôle |
|---|---|---|
| `admin@example.com` | `password` | Administrateur |
| `client@example.com` | `password` | Client avec demande terminée, avis, favori et réclamation |
| `fournisseur@example.com` | `password` | Fournisseur approuvé avec offres et zones |
| `fournisseur-attente@example.com` | `password` | Fournisseur en attente de validation |

Le jeu de données comprend quatre catégories, deux services approuvés, un service en attente, une demande complétée, un devis accepté, une conversation, un avis publié, un favori, une réclamation et une sanction. `DatabaseSeeder` est idempotent.

## Configuration

Variables ajoutées dans `.env.example` :

| Variable | Défaut | Usage |
|---|---|---|
| `SERVICEHUB_MAX_RADIUS_KM` | `50` | Rayon maximal acceptor dans la recherche. |
| `SERVICEHUB_AREA_MAX_KM` | `50` | Rayon maximal d’une zone d’intervention. |
| `SERVICEHUB_UPLOAD_MAX_KB` | `2048` | Taille maximale des images et pièces jointes. |
| `SITE_READ_ONLY` | `false` | Active le middleware `writable` qui bloque les écritures. |

Les valeurs métier sont lues via `config('servicehub.*')`.

## Géolocalisation et confidentialité

Lorsque le navigateur fournit des coordonnées, le catalogue calcule les fournisseurs dont le rayon couvre la position. Sans coordonnées — ou si le visiteur refuse la géolocalisation — le filtre replie sur la ville et le gouvernorat déclarés. Les latitudes et longitudes des fournisseurs ne sont jamais affichées dans les vues ni sérialisées dans les réponses publiques.

## Tests

```bash
php artisan test
```

La suite couvre notamment l’interdiction du rôle admin à l’inscription, l’état `pending` des fournisseurs, la visibilité des offres et profils modérés, le repli géographique, la matrice des policies, les guest 302 / utilisateur connecté 403, la validation française, le cycle demande/devis/avis, les favoris, les réclamations, les sanctions et les seeders.
