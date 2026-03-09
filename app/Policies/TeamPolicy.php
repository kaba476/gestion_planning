<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    /**
     * Liste / vue des équipes : admin uniquement.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Team $team): bool
    {
        return $user->isAdmin();
    }

    /**
     * Créer une équipe : admin uniquement.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Modifier une équipe : admin uniquement.
     */
    public function update(User $user, Team $team): bool
    {
        return $user->isAdmin();
    }

    /**
     * Supprimer une équipe : admin uniquement.
     */
    public function delete(User $user, Team $team): bool
    {
        return $user->isAdmin();
    }
}
