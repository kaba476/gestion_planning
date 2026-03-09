<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Contrôleur de base de l'application.
 * Tous les contrôleurs en héritent.
 * Le trait AuthorizesRequests permet d'utiliser $this->authorize() pour vérifier les policies.
 */
abstract class Controller
{
    use AuthorizesRequests;
}
