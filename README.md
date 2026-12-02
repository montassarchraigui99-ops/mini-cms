# Mini-CMS

## Description

Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+), 3e année MDW, ISET Sidi Bouzid. Il propose un site public d'articles, un back-office authentifié avec rôles, une API JSON paginée, des jetons Sanctum et des tests Pest.

Auteur : Montassar Chraigui, groupe MDW32. Dépôt : https://github.com/montassarchraigui99-ops/mini-cms

## Fonctionnalités

- Pages publiques : accueil, à propos, heure, liste des articles, détail, archive par année, filtre par catégorie et par tag.
- Back-office web : CRUD des articles, catégories et tags, publication/dépublication, extrait, messages flash et validation en français.
- Authentification écrite à la main : inscription, connexion, déconnexion, hachage `Hash::make`, `Auth::attempt`, régénération de session.
- Autorisations : rôles `author`/`admin`, middleware `admin`, Gates `manage-categories` et `manage-tags`, `PostPolicy` (`view/create/update/delete`), scope `visibleTo` pour les brouillons.
- API lecture : articles publiés paginés avec `per_page`, filtres `category` et `tag`, détail article, catégories, tags, compteurs d'articles publiés.
- API écriture : authentification par jeton Sanctum, création/modification/suppression d'articles protégées par `auth:sanctum` et `PostPolicy`.
- Qualité : tests Pest de fonctionnalités, validation FR, erreurs JSON 401/403/404/422, SQLite.

## Routes disponibles

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | / | home | PageController@home |
| GET | /a-propos | bout | PageController@about |
| GET | /heure | 	ime | PageController@time |
| GET | /posts | posts.index | PostController@index |
| GET | /posts/archive/{year} | posts.archive | PostController@archive |
| GET | /posts/categorie/{category:slug} | posts.category | PostController@byCategory |
| GET | /posts/tag/{tag:slug} | posts.tag | PostController@byTag |
| GET | /posts/create | posts.create | PostController@create |
| POST | /posts | posts.store | PostController@store |
| GET | /posts/{post} | posts.show | PostController@show |
| GET | /posts/{post}/edit | posts.edit | PostController@edit |
| PUT | /posts/{post} | posts.update | PostController@update |
| DELETE | /posts/{post} | posts.destroy | PostController@destroy |
| PATCH | /posts/{post}/publication | posts.publication | PostController@togglePublication |
| GET | /admin/categories | dmin.categories.index | CategoryController@index |
| GET | /admin/categories/create | dmin.categories.create | CategoryController@create |
| POST | /admin/categories | dmin.categories.store | CategoryController@store |
| GET | /admin/categories/{category}/edit | dmin.categories.edit | CategoryController@edit |
| PUT | /admin/categories/{category} | dmin.categories.update | CategoryController@update |
| DELETE | /admin/categories/{category} | dmin.categories.destroy | CategoryController@destroy |
| GET | /admin/tags | dmin.tags.index | TagController@index |
| GET | /admin/tags/create | dmin.tags.create | TagController@create |
| POST | /admin/tags | dmin.tags.store | TagController@store |
| GET | /admin/tags/{tag}/edit | dmin.tags.edit | TagController@edit |
| PUT | /admin/tags/{tag} | dmin.tags.update | TagController@update |
| DELETE | /admin/tags/{tag} | dmin.tags.destroy | TagController@destroy |
| GET | /inscription | egister | Auth\RegisterController@create |
| POST | /inscription | egister.store | Auth\RegisterController@store |
| GET | /connexion | login | Auth\LoginController@create |
| POST | /connexion | login.store | Auth\LoginController@store |
| POST | /deconnexion | logout | Auth\LoginController@destroy |
| GET | /api/posts | pi.posts.index | Api\PostController@index |
| GET | /api/posts/{post} | pi.posts.show | Api\PostController@show |
| GET | /api/categories | pi.categories.index | Api\CategoryController@index |
| GET | /api/categories/{category} | pi.categories.show | Api\CategoryController@show |
| GET | /api/tags | pi.tags.index | Api\TagController@index |
| GET | /api/tags/{tag} | pi.tags.show | Api\TagController@show |
| POST | /api/login | pi.login | Api\AuthController@login |
| POST | /api/logout | pi.logout | Api\AuthController@logout |
| POST | /api/posts | pi.posts.store | Api\PostController@store |
| PUT/PATCH | /api/posts/{post} | pi.posts.update | Api\PostController@update |
| DELETE | /api/posts/{post} | pi.posts.destroy | Api\PostController@destroy |
## Installation

### Bash

```bash
git clone https://github.com/montassarchraigui99-ops/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/montassarchraigui99-ops/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

Ouvrir ensuite http://localhost:8000.

## Comptes de test

Après `php artisan migrate:fresh --seed` :

| Email | Mot de passe | Rôle |
|---|---|---|
| test@example.com | password | admin |
| alice@example.com | password | author |
| bob@example.com | password | author |
| charlie@example.com | password | author |

## API

### Endpoints

| Méthode | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/api/login` | Non | Reçoit `email` et `password`, renvoie un jeton Bearer Sanctum. |
| POST | `/api/logout` | Bearer | Révoque le jeton courant. |
| GET | `/api/user` | Bearer | Renvoie l'utilisateur authentifié. |
| GET | `/api/posts` | Non | Liste paginée des articles publiés. Filtres : `per_page` (1-50), `category`, `tag`. |
| GET | `/api/posts/{post}` | Non* | Détail d'un article. Un brouillon nécessite un jeton autorisé. |
| POST | `/api/posts` | Bearer | Crée un article pour l'utilisateur du jeton. |
| PUT/PATCH | `/api/posts/{post}` | Bearer | Modifie un article si la `PostPolicy` l'autorise. |
| DELETE | `/api/posts/{post}` | Bearer | Supprime un article si la `PostPolicy` l'autorise. |
| GET | `/api/categories` | Non | Liste des catégories avec `posts_count` publié. |
| GET | `/api/categories/{category}` | Non | Détail d'une catégorie. |
| GET | `/api/tags` | Non | Liste des tags avec `posts_count` publié. |
| GET | `/api/tags/{tag}` | Non | Détail d'un tag. |

\* `GET /api/posts/{post}` est public pour les articles publiés ; la Policy `view` contrôle l'accès aux brouillons.

### Authentification par jeton

1. Envoyer `POST /api/login` avec `Accept: application/json` et un corps JSON `email`, `password`.
2. Récupérer `token` dans la réponse 201.
3. Envoyer les requêtes protégées avec `Authorization: Bearer VOTRE_JETON`.
4. Appeler `POST /api/logout` avec le même jeton pour le révoquer.

### Codes d'erreur

| Code | Signification | Cas typique |
|---|---|---|
| 200 | OK | Lecture réussie. |
| 201 | Created | Connexion API ou création d'article. |
| 204 | No Content | Déconnexion ou suppression réussie. |
| 401 | Unauthorized | Jeton absent, invalide ou révoqué. |
| 403 | Forbidden | Authentifié mais non autorisé par la Policy/Gate. |
| 404 | Not Found | Ressource inexistante. |
| 422 | Unprocessable Content | Validation échouée (champs invalides, slug inconnu, `per_page` hors bornes). |

### Exemple curl.exe

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

Pour l'essayer, remplacez `VOTRE_JETON` par un jeton obtenu avec `POST /api/login`. La réponse attendue est un statut `204 No Content` sans corps.

## Captures d'écran

### Page d'accueil

![Page d'accueil de Mini-CMS](screenshots/s01-accueil.png)

### Page Bienvenue

![Page Bienvenue](screenshots/s01-bienvenue.png)

### Liste des routes

![Sortie de php artisan route:list](screenshots/s01-route-list.png)

### Page À propos

![Page À propos](screenshots/s02-a-propos.png)

### Session 08

![Formulaire de modification avec la catégorie et les tags](screenshots/s08-formulaire-relations.png)

![Page des articles d'une catégorie](screenshots/s08-page-categorie.png)

### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

### Session 10

Back-office des catégories et des tags, messages de validation en français, pages 404 et 503 dans le layout du site.

![Formulaire de catégorie envoyé vide, avec les messages de validation en français](screenshots/s10-validation.png)

![Page 404 du site pour une adresse inconnue](screenshots/s10-404.png)

### Session 11

![Barre de navigation d'un utilisateur connecté, avec le message « Vous êtes connecté. »](screenshots/s11-connexion.png)

![Page 403 quand un auteur ouvre la modification de l'article d'un autre auteur](screenshots/s11-interdit.png)

### Session 12

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

### Session 13

![Postman : GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-postman-liste.png)

![Postman : GET /api/posts?per_page=500, réponse 422](screenshots/s13-postman-422.png)

### Session 14

![Postman : POST /api/posts avec un jeton Bearer, réponse 201 Created](screenshots/s14-postman-201.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](screenshots/s14-postman-403.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

J'ai gardé la même `PostPolicy` pour le site web et pour l'API parce que la règle métier est la même : savoir qui peut créer, modifier ou supprimer un article. Les Form Requests du web appellent déjà `authorize()`, donc l'API les réutilise sans dupliquer la logique. Résultat : si on change une règle d'autorisation, le comportement reste cohérent des deux côtés, et l'API ne devient pas un contournement des droits.

### Pourquoi preventLazyLoading est activé

Le chargement paresseux peut cacher des requêtes N+1 : le code fonctionne, mais il déclenche une requête supplémentaire par article ou par relation. Avec `preventLazyLoading()` activé hors production, Laravel signale immédiatement ces accès pendant le développement et dans les tests, ce qui oblige à charger explicitement les relations avec `with()` ou `load()`. En production, je ne l'active pas pour éviter de transformer un oubli non détecté en erreur fatale côté utilisateur.

### Pourquoi l'API utilise des jetons et non la session

Les clients API ne sont pas tous des navigateurs : Postman, une application mobile ou un script n'ont pas naturellement de cookie de session Laravel ni de protection CSRF comme un formulaire Blade. Sanctum permet d'émettre un jeton Bearer par client, facile à envoyer dans l'en-tête `Authorization`. Le jeton peut être révoqué individuellement à la déconnexion sans invalider la session web de l'utilisateur, ce qui sépare proprement l'authentification navigateur et l'authentification API.
