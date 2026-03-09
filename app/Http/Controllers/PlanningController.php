<?php

namespace App\Http\Controllers;

use App\Models\Planning;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanningController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Planning::class);

        $plannings = Planning::with('user')->orderBy('date')->orderBy('heure_debut')->get();

        return view('plannings.index', compact('plannings'));
    }

    public function create(): View
    {
        $this->authorize('create', Planning::class);

        $employes = User::where('role', User::ROLE_EMPLOYE)->orderBy('name')->get();

        return view('plannings.create', compact('employes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Planning::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'tache' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Planning::create($validated);

        return redirect()->route('plannings.index')->with('success', 'Planning créé avec succès.');
    }

    public function edit(Planning $planning): View
    {
        $this->authorize('update', $planning);

        $employes = User::where('role', User::ROLE_EMPLOYE)->orderBy('name')->get();

        return view('plannings.edit', compact('planning', 'employes'));
    }

    public function update(Request $request, Planning $planning): RedirectResponse
    {
        $this->authorize('update', $planning);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i', 'after:heure_debut'],
            'tache' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $planning->update($validated);

        return redirect()->route('plannings.index')->with('success', 'Planning modifié avec succès.');
    }

    public function destroy(Planning $planning): RedirectResponse
    {
        $this->authorize('delete', $planning);

        $planning->delete();

        return redirect()->route('plannings.index')->with('success', 'Planning supprimé.');
    }

    /**
     * Consultation du planning par l'employé connecté (uniquement ses plannings).
     * Protégé par middleware auth + employe ; les données sont filtrées par utilisateur.
     */
    public function myPlanning(): View
    {
        $plannings = auth()->user()
            ->plannings()
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        return view('plannings.my-planning', compact('plannings'));
    }
}
