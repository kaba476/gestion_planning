<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $aujourdhui = Carbon::today();

        $planningDuJour = $user->plannings()
            ->whereDate('date', $aujourdhui)
            ->orderBy('heure_debut')
            ->get();

        $prochainsPlannings = $user->plannings()
            ->whereDate('date', '>', $aujourdhui)
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->limit(10)
            ->get();

        return view('dashboard.employe', compact('planningDuJour', 'prochainsPlannings'));
    }
}
