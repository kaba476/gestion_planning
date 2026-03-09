@extends('layouts.app-admin')

@section('title', 'Tableau de bord Admin')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Tableau de bord</h1>
            <p class="mt-1 text-gray-500">Vue d'ensemble de l'application</p>
        </div>

        {{-- Statistiques --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('teams.index') }}" class="block bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-indigo-200 hover:shadow transition">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Équipes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $nombreEquipes }}</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('users.index') }}" class="block bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-indigo-200 hover:shadow transition">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Employés</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $nombreEmployes }}</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('plannings.index') }}" class="block bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-indigo-200 hover:shadow transition">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Plannings</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $nombrePlannings }}</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Accès rapide --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-medium text-gray-800 mb-4">Accès rapide</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('teams.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Équipes</a>
                <a href="{{ route('users.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Utilisateurs</a>
                <a href="{{ route('plannings.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">Plannings</a>
            </div>
        </div>
    </div>
@endsection
