# laravel-music – Plateforme d'écoute de musique (Laravel + Vue)

Application web de musique développée avec **Laravel 12**, **Inertia.js** et **Vue 3**. On peut écouter des morceaux, créer ses playlists, et les administrateurs gèrent le catalogue. Une petite API protégée par clé permet de récupérer ses playlists depuis l'extérieur.

## Fonctionnalités

- **Catalogue de morceaux** (page d'accueil `/`) : liste des morceaux avec titre, artiste, pochette et lecteur audio.
- **Gestion des morceaux (admins uniquement)** : ajout, modification et suppression d'un morceau avec envoi de la pochette (jpg, png, svg) et du fichier audio (mp3, wav). L'accès est contrôlé par le middleware `IsAdmin` et la colonne `is_admin` des utilisateurs.
- **Playlists** (`/playlists`, utilisateur connecté) : créer, afficher, modifier et supprimer ses playlists, et y ajouter des morceaux.
- **Comptes** : inscription, connexion, mot de passe oublié, vérification d'e-mail, page de profil et choix du thème clair / sombre (kit de démarrage Laravel + Vue).
- **Clés d'API** (`/dashboard/api-keys`) : chaque utilisateur peut générer et supprimer ses clés.
- **API** :
  - `GET /api/playlists` avec l'en-tête `x-api-key: <clé>` renvoie les playlists de l'utilisateur avec leurs morceaux ;
  - `GET /api/user` avec un jeton Sanctum.

### Modèle de données

| Table | Contenu |
|---|---|
| `users` | comptes (+ `is_admin`) |
| `tracks` | `uuid`, `title`, `artist`, `image`, `music`, `display`, `play_count` |
| `playlists` | `uuid`, `user_id`, `title` |
| `playlist_track` | liaison playlists ↔ morceaux |
| `api_keys` | `uuid`, `user_id`, `name`, `key` |

## Technologies

- PHP 8.2+, Laravel 12, Laravel Sanctum
- Inertia.js 2 + Vue 3 + TypeScript
- Tailwind CSS, composants shadcn-vue
- Vite
- MySQL
- GitHub Actions (lint et tests)

## Installation

Prérequis : PHP 8.2+, [Composer](https://getcomposer.org/), [Node.js](https://nodejs.org/) 20+ et MySQL.

```bash
git clone https://github.com/herm09/laravel-music.git
cd laravel-music

composer install
npm install

cp .env.example .env
php artisan key:generate
```

1. Créer une base MySQL (par exemple `laravel`) et renseigner `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `.env`.
2. Créer les tables et les données de test :
   ```bash
   php artisan migrate --seed
   ```
   Le *seeder* crée 10 utilisateurs, 50 morceaux et un administrateur **test@example.com** / mot de passe **`password`**.
3. Rendre les fichiers envoyés (pochettes, musiques) accessibles depuis le navigateur :
   ```bash
   php artisan storage:link
   ```

## Lancement

```bash
composer run dev
```

Cette commande lance en même temps le serveur Laravel, la file d'attente, les logs et Vite. Ouvrir ensuite http://localhost:8000.

On peut aussi lancer séparément `php artisan serve` et `npm run dev`.

## Autres commandes

| Commande | Rôle |
|---|---|
| `php artisan test` | Tests (PHPUnit) |
| `npm run build` | Build des fichiers front pour la production |
| `npm run lint` | ESLint |
| `npm run format` | Prettier |

> Remarque : la route `GET /api/playlists` utilise le middleware `auth.apikey` (`app/Http/Middleware/ApiKeyAuth.php`), mais cet alias n'est pas encore déclaré. Pour que la route fonctionne, ajouter cette ligne dans le bloc `->withMiddleware(...)` de `bootstrap/app.php` :
> ```php
> $middleware->alias(['auth.apikey' => \App\Http\Middleware\ApiKeyAuth::class]);
> ```
