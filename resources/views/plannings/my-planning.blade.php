@extends('layouts.app')

@section('title', 'Mon planning')

@section('content')
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('employe.dashboard') }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">← Tableau de bord</a>
                <h1 class="text-2xl font-semibold text-gray-800">Mon planning</h1>
            </div>
            <p class="text-sm text-gray-500">Bienvenue, <strong>{{ auth()->user()->name }}</strong></p>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if ($plannings->isEmpty())
                <div class="p-8 text-center text-gray-500">
                    Vous n'avez aucun planning pour le moment.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Heure début</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Heure fin</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tâche</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($plannings as $planning)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $planning->date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ substr($planning->heure_debut, 0, 5) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ substr($planning->heure_fin, 0, 5) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $planning->tache }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
