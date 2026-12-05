# Mini-CMS

## Description

Mini-CMS est une application de publication construite avec Laravel 13 et PHP 8.3+. Elle rassemble un site public, un espace d'administration, une API JSON et une suite de tests Pest.

Projet fil rouge de l'Atelier Framework Côté Serveur, 3e année MDW, ISET Sidi Bouzid. Auteur : Oumayma Miri, groupe MDW32.

## Fonctionnalités

- Pages publiques et liste d'articles publiés, avec pagination, archives et filtres par catégorie ou tag.
- Comptes auteur et administrateur, formulaires d'inscription et de connexion, contrôle de visibilité et gestion des articles.
- Gestion des catégories et des tags réservée aux administrateurs.
- API JSON pour les articles, catégories et tags. Les listes de catégories et de tags exposent le nombre d'articles publiés.
- Écritures de l'API protégées par jeton Sanctum et autorisées par les mêmes politiques que le site.
- Validation et messages en français, pages d'erreur personnalisées et tests automatisés.

## Installation

Prérequis : PHP 8.3 ou supérieur avec les extensions `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite` et `sqlite3`, Composer, Node.js avec npm, et Git.

### Bash

```bash
git clone https://github.com/Oumayma-miri/mini-cms.git
cd mini-cms
composer install
npm install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/Oumayma-miri/mini-cms.git
Set-Location mini-cms
composer install
npm install
copy .env.example .env
if (-not (Test-Path database\database.sqlite)) {
    New-Item database\database.sqlite -ItemType File | Out-Null
}
php artisan key:generate
php artisan migrate --seed
composer run dev
```

L'application est accessible à l'adresse http://localhost:8000. La commande `composer run dev` démarre les processus de développement Laravel et Vite.

## Comptes de test

Le seeder crée un administrateur et deux comptes auteur. Les adresses des auteurs sont générées aléatoirement par la fabrique ; le mot de passe de ces comptes est également `password`.

| Rôle | Adresse | Mot de passe |
|---|---|---|
| Administrateur | `test@example.com` | `password` |
| Auteur | Adresse générée par le seeder | `password` |

Ces comptes sont réservés au développement local. N'utilisez pas ces identifiants en production.

## API

Les routes API utilisent le préfixe `http://localhost:8000/api`. Les lectures des articles, catégories et tags sont publiques. Les écritures d'articles et les routes utilisateur nécessitent une authentification par jeton.

### Endpoints

| Méthode | URI | Nom de route | Accès et résultat |
|---|---|---|---|
| GET | `/api/posts` | `api.posts.index` | Public ; articles publiés paginés, filtrables par `category` et `tag` |
| GET | `/api/posts/{post}` | `api.posts.show` | Public pour un article publié ; sinon autorisé selon les droits |
| POST | `/api/posts` | `api.posts.store` | Jeton requis ; crée un article |
| PUT/PATCH | `/api/posts/{post}` | `api.posts.update` | Jeton requis ; modification autorisée selon la politique |
| DELETE | `/api/posts/{post}` | `api.posts.destroy` | Jeton requis ; suppression autorisée selon la politique |
| GET | `/api/categories` | `api.categories.index` | Public ; catégories avec le nombre d'articles publiés |
| GET | `/api/categories/{category}` | `api.categories.show` | Public ; détail d'une catégorie et son nombre d'articles publiés |
| GET | `/api/tags` | `api.tags.index` | Public ; tags avec le nombre d'articles publiés |
| GET | `/api/tags/{tag}` | `api.tags.show` | Public ; détail d'un tag et son nombre d'articles publiés |
| POST | `/api/login` | `api.login` | Public ; échange les identifiants contre un jeton |
| POST | `/api/logout` | `api.logout` | Jeton requis ; révoque le jeton courant |
| GET | `/api/user` | — | Jeton requis ; renvoie l'utilisateur authentifié |

Les réponses des ressources utilisent une clé `data`. Les filtres de la liste des articles acceptent les slugs `category` et `tag`, par exemple `/api/posts?tag=tests`. Le paramètre `per_page` règle le nombre d'articles par page.

### Authentification par jeton

Envoyez `POST /api/login` avec un corps JSON contenant `email` et `password`. Une connexion réussie renvoie un jeton Sanctum et son type `Bearer`. Transmettez ce jeton dans l'en-tête `Authorization: Bearer ...` pour appeler `/api/user`, `/api/logout` ou les routes d'écriture. La déconnexion supprime uniquement le jeton utilisé pour cette requête et renvoie le statut `204` sans corps.

### Codes d'erreur

| Code | Signification |
|---|---|
| `401 Unauthorized` | Jeton absent ou invalide pour une route protégée |
| `403 Forbidden` | Utilisateur authentifié sans droit d'accès à l'action |
| `404 Not Found` | Article, catégorie, tag ou route introuvable |
| `422 Unprocessable Entity` | Identifiants, paramètres ou données envoyés invalides |

Les réponses d'erreur de validation et d'autorisation de l'API sont au format JSON. Une erreur de validation contient un message et les erreurs associées aux champs concernés.

### Exemple curl.exe

Obtenir un jeton avec le compte administrateur de test :

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" --data-raw '{"email":"test@example.com","password":"password"}' http://localhost:8000/api/login
```

Copiez le jeton renvoyé et utilisez-le pour vous déconnecter. Remplacez `VOTRE_JETON` par ce jeton local ; ne publiez ni ne partagez un vrai jeton.

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

La déconnexion renvoie `204 No Content` : elle n'affiche aucun corps de réponse.

## Captures d'écran

Les images ci-dessous sont stockées dans `screenshots/` et s'affichent directement sur GitHub.

![Page d'accueil](screenshots/s01-accueil.png.png)
![Message de bienvenue](screenshots/s01-bienvenue.png.png)
![Affichage de l'heure](screenshots/s01-heure.png.png)
![Liste des routes](screenshots/s01-routes.png.png)
![Page À propos](screenshots/s02-a-propos.png)
![Page d'accueil avec le layout](screenshots/s03-accueil.png)
![Détail d'un article](screenshots/s03-article.png)
![Liste des articles](screenshots/s03-articles.png)
![Liste des articles de la session 04](screenshots/s04-articles.png)
![Liste paginée des articles](screenshots/s05-articles.png)
![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)
![Formulaire de modification](screenshots/s06-modification.png.png)
![Confirmation de suppression](screenshots/s06-suppression.png.png)
![Détail d'un article et ses tags](screenshots/s07-detail-tags.png.png)
![Liste des articles avec leurs relations](screenshots/s07-liste-relations.png.png)
![Formulaire des relations](screenshots/s08-formulaire-relations.png.png)
![Page d'une catégorie](screenshots/s08-page-categorie.png.png)
![Article introuvable](screenshots/s09-article-introuvable.png.png)
![Message flash après une action](screenshots/s09-message-flash.png.png)
![Page 404](screenshots/s10-404.png.png)
![Messages de validation en français](screenshots/s10-validation.png.png)
![Connexion au site](screenshots/s11-connexion.png.png)
![Accès interdit à l'article d'un autre auteur](screenshots/s11-interdit.png.png)
![Accès administrateur refusé à un auteur](screenshots/s12-admin-interdit.png.png)
![Menu d'un compte auteur](screenshots/s12-menu-auteur.png.png)
![Réponse paginée de l'API des articles dans Postman](screenshots/s13-postman-liste.png)
![Erreur 422 de validation dans Postman](screenshots/s13-postman-422.png)
![Requête API sans authentification dans Postman](screenshots/s14-postman-201.png.png)
![Réponse 403 de l'API dans Postman](screenshots/s14-postman-403.png.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

Le site et l'API doivent appliquer les mêmes règles sur les articles. La `PostPolicy` centralise les décisions de création, de modification et de suppression ; les requêtes de l'API la consultent au lieu de refaire les contrôles dans chaque route. Ainsi, modifier la règle d'accès ne crée pas deux comportements divergents.

### Pourquoi preventLazyLoading est activé

Une relation utilisée dans une boucle sans chargement préalable peut déclencher une requête supplémentaire par article (problème N+1). En environnement non productif, `preventLazyLoading` rend cet oubli visible pendant le développement et les tests. Il est désactivé en production pour éviter qu'une violation ne fasse échouer une requête du site.

### Pourquoi l'API utilise des jetons et non la session

Les appels d'API ne reposent pas sur une session de navigateur : le client présente explicitement un jeton Bearer à chaque requête protégée. Sanctum associe le jeton à son appareil ou client ; la déconnexion révoque ce jeton précis sans déconnecter les autres appareils de l'utilisateur.
