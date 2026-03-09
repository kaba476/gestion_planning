# Gestion Planning

Application web de gestion des plannings d'équipe, développée avec **Laravel**, **Blade** et **TailwindCSS**.

## Fonctionnalités

- **Authentification** : connexion, inscription, déconnexion
- **Rôles** : Administrateur et Employé
- **Admin** : gestion des équipes, des utilisateurs et des plannings
- **Employé** : consultation du planning du jour et des prochains plannings

## Prérequis

- PHP 8.2+
- Composer
- Node.js et npm
- SQLite (ou MySQL)

## Installation

```bash
# Cloner le dépôt
git clone https://github.com/kaba476/gestion_planning.git
cd gestion_planning

# Installer les dépendances PHP
composer install

# Copier le fichier d'environnement et générer la clé
cp .env.example .env
php artisan key:generate

# Créer la base SQLite (ou configurer MySQL dans .env)
touch database/database.sqlite
php artisan migrate

# Installer les dépendances front et compiler les assets
npm install
npm run build

# Lancer le serveur
php artisan serve
```

Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Compte de test

- **Email :** admin@example.com  
- **Mot de passe :** password  

## Technologies

- Laravel 12
- Blade
- TailwindCSS
- Vite

## Auteur

Projet Gestion Planning
