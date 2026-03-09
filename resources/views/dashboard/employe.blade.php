@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- En-tête --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Tableau de bord</h1>
            <p class="mt-1 text-slate-500">Bienvenue, <strong class="text-slate-700">{{ auth()->user()->name }}</strong></p>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('mon-planning') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Voir tout mon planning
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>

        {{-- Planning du jour --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                <h2 class="text-lg font-semibold text-slate-800">Planning du jour</h2>
                <p class="text-sm text-slate-500 mt-0.5">{{ now()->translatedFormat('l d F Y') }}</p>
            </div>
            @if ($planningDuJour->isEmpty())
                <div class="p-10 text-center">
                    <div class="inline-flex w-12 h-12 rounded-full bg-slate-100 items-center justify-center text-slate-400 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-slate-500">Aucun créneau prévu aujourd'hui.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($planningDuJour as $p)
                        <li class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-slate-50/50 transition">
                            <div class="min-w-0">
                                <p class="font-medium text-slate-900">{{ $p->tache }}</p>
                                @if ($p->description)
                                    <p class="text-sm text-slate-500 mt-0.5">{{ $p->description }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                    {{ substr($p->heure_debut, 0, 5) }} – {{ substr($p->heure_fin, 0, 5) }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Prochains plannings --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                <h2 class="text-lg font-semibold text-slate-800">Prochains plannings</h2>
                <p class="text-sm text-slate-500 mt-0.5">Les 10 prochaines dates</p>
            </div>
            @if ($prochainsPlannings->isEmpty())
                <div class="p-10 text-center">
                    <div class="inline-flex w-12 h-12 rounded-full bg-slate-100 items-center justify-center text-slate-400 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-slate-500">Aucun planning à venir.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Heure</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tâche</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($prochainsPlannings as $p)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $p->date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ substr($p->heure_debut, 0, 5) }} – {{ substr($p->heure_fin, 0, 5) }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $p->tache }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
