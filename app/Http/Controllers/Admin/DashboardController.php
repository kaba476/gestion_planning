<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Planning;
use App\Models\Team;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $nombreEquipes = Team::count();
        $nombreEmployes = User::where('role', User::ROLE_EMPLOYE)->count();
        $nombrePlannings = Planning::count();

        return view('dashboard.admin', compact('nombreEquipes', 'nombreEmployes', 'nombrePlannings'));
    }
}
