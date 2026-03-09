<?php

namespace App\Policies;

use App\Models\Planning;
use App\Models\User;

/**
 * Policy (règles d'autorisation) pour le modèle Planning.
 * Définit qui peut voir, créer, modifier ou supprimer un planning.
 */
class PlanningPolicy
{
    /**
     * Liste des plannings : admin uniquement.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Voir un planning : propriétaire (employé) ou admin.
     */
    public function view(User $user, Planning $planning): bool
    {
        return $user->isAdmin() || $planning->user_id === $user->id;
    }

    /**
     * Créer un planning : admin uniquement.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Modifier un planning : admin uniquement.
     */
    public function update(User $user, Planning $planning): bool
    {
        return $user->isAdmin();
    }

    /**
     * Supprimer un planning : admin uniquement.
     */
    public function delete(User $user, Planning $planning): bool
    {
        return $user->isAdmin();
    }
}
