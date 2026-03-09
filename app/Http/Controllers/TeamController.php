<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur des équipes (CRUD).
 * Réservé aux admins : chaque action vérifie les droits via la TeamPolicy.
 */
class TeamController extends Controller
{
    /** Liste toutes les équipes avec le nombre de membres */
    public function index(): View
    {
        $this->authorize('viewAny', Team::class);

        $teams = Team::withCount('users')->orderBy('nom')->get();

        return view('teams.index', compact('teams'));
    }

    public function create(): View
    {
        $this->authorize('create', Team::class);

        return view('teams.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Team::class);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Team::create($validated);

        return redirect()->route('teams.index')->with('success', 'Équipe créée avec succès.');
    }

    public function edit(Team $team): View
    {
        $this->authorize('update', $team);

        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('update', $team);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $team->update($validated);

        return redirect()->route('teams.index')->with('success', 'Équipe modifiée avec succès.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $this->authorize('delete', $team);

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Équipe supprimée.');
    }
}
