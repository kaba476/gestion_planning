# Structure du projet — Gestion des plannings d'équipe

Ce document décrit les étapes réalisées pour préparer l'application Laravel (sans les fonctionnalités métier).

---

## 1. Structure du projet Laravel

Le projet est un projet Laravel standard, situé dans `gestion_planning/`.

### Dossiers principaux

| Dossier | Rôle |
|--------|------|
| **app/** | Logique métier : modèles, contrôleurs, fournisseurs de services |
| **app/Http/Controllers/** | Contrôleurs (équipes, utilisateurs, plannings) |
| **app/Models/** | Modèles Eloquent (ex. `User.php`) |
| **config/** | Fichiers de configuration (database, app, etc.) |
| **database/** | Migrations, seeders, factories |
| **public/** | Point d’entrée web (`index.php`), assets compilés |
| **resources/views/** | Vues Blade (layouts, équipes, utilisateurs, plannings) |
| **resources/css/** | Feuilles de style (Tailwind) |
| **resources/js/** | Scripts front (Vite) |
| **routes/** | Définition des routes (`web.php`, `api.php`) |
| **storage/** | Fichiers générés, cache, logs |
| **vendor/** | Dépendances Composer |

L’architecture suit le **MVC** : les **routes** pointent vers des **contrôleurs**, qui utilisent des **modèles** et renvoient des **vues**.

---

## 2. Connexion à la base de données MySQL

La connexion est configurée pour **MySQL** dans le fichier **`.env`** :

- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=gestion_planning`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (à remplir si votre MySQL a un mot de passe)

**À faire de votre côté :**

1. Créer la base MySQL :  
   `CREATE DATABASE gestion_planning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
2. Adapter `DB_USERNAME` et `DB_PASSWORD` si besoin.
3. Vérifier la connexion :  
   `php artisan migrate`  
   (une fois les migrations créées).

Le fichier **`config/database.php`** contient déjà la configuration MySQL ; Laravel lit les valeurs depuis `.env`.

---

## 3. TailwindCSS

TailwindCSS est déjà installé et branché sur **Vite**.

- **package.json** : dépendances `tailwindcss`, `@tailwindcss/vite`, `laravel-vite-plugin`, `vite`.
- **vite.config.js** : plugin Tailwind et entrées `resources/css/app.css` et `resources/js/app.js`.
- **resources/css/app.css** : `@import 'tailwindcss'` et éventuelles variables `@theme`.

Dans les vues Blade, les assets sont chargés avec :

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

- En développement : `npm run dev` (Vite + rechargement à chaud).
- Pour la production : `npm run build` (fichiers dans `public/build/`).

Vous pouvez utiliser les classes Tailwind (ex. `class="p-6 text-xl"`) dans toutes les vues.

---

## 4. Structure MVC préparée

### Contrôleurs (app/Http/Controllers/)

| Fichier | Rôle prévu |
|---------|------------|
| **TeamController.php** | Gestion des équipes |
| **UserController.php** | Gestion des utilisateurs |
| **PlanningController.php** | Gestion des plannings |

Ils sont vides pour l’instant (pas de logique métier).

### Vues (resources/views/)

- **layouts/app.blade.php** : layout principal (HTML, Vite, `@yield('title')`, `@yield('content')`).
- **teams/index.blade.php** : page liste équipes (placeholder).
- **users/index.blade.php** : page liste utilisateurs (placeholder).
- **plannings/index.blade.php** : page liste plannings (placeholder).

Chaque page étend `layouts.app` et affiche un titre + un court texte « à implémenter ».

### Modèles (app/Models/)

- **User.php** : fourni par Laravel. Les futurs modèles (Team, Planning, etc.) iront dans ce dossier.

---

## Récapitulatif

1. **Structure Laravel** : projet standard dans `gestion_planning/`, MVC en place.
2. **MySQL** : configuré dans `.env` ; créer la base et lancer les migrations quand elles existeront.
3. **TailwindCSS** : installé et utilisé via Vite dans les vues.
4. **MVC** : contrôleurs (Team, User, Planning), layout Blade, vues placeholder pour équipes, utilisateurs et plannings.

Les fonctionnalités (CRUD, consultation du planning par employé, etc.) seront à ajouter dans une phase suivante.
