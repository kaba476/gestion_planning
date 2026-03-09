<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Liste des utilisateurs : admin uniquement.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Créer un utilisateur : admin uniquement.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Modifier un utilisateur : admin uniquement.
     */
    public function update(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Supprimer un utilisateur : admin uniquement.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin();
    }
}
