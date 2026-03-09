@extends('layouts.app-admin')

@section('title', 'Modifier le planning')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('plannings.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Retour aux plannings</a>
            <h1 class="mt-2 text-2xl font-semibold text-gray-800">Modifier le planning</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('plannings.update', $planning) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700">Employé <span class="text-red-500">*</span></label>
                    <select name="user_id" id="user_id" required
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('user_id') border-red-500 @enderror">
                        <option value="">— Choisir un employé —</option>
                        @foreach ($employes as $employe)
                            <option value="{{ $employe->id }}" {{ old('user_id', $planning->user_id) == $employe->id ? 'selected' : '' }}>{{ $employe->name }} ({{ $employe->email }})</option>
                        @endforeach
                    </select>
                    @if ($employes->isEmpty())
                        <p class="mt-1 text-sm text-amber-600">Aucun employé.</p>
                    @endif
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date" id="date" value="{{ old('date', $planning->date->format('Y-m-d')) }}" required
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('date') border-red-500 @enderror">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="heure_debut" class="block text-sm font-medium text-gray-700">Heure début <span class="text-red-500">*</span></label>
                        <input type="time" name="heure_debut" id="heure_debut" value="{{ old('heure_debut', substr($planning->heure_debut ?? '', 0, 5)) }}" required
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('heure_debut') border-red-500 @enderror">
                        @error('heure_debut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="heure_fin" class="block text-sm font-medium text-gray-700">Heure fin <span class="text-red-500">*</span></label>
                        <input type="time" name="heure_fin" id="heure_fin" value="{{ old('heure_fin', substr($planning->heure_fin ?? '', 0, 5)) }}" required
                               class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('heure_fin') border-red-500 @enderror">
                        @error('heure_fin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="tache" class="block text-sm font-medium text-gray-700">Tâche <span class="text-red-500">*</span></label>
                    <input type="text" name="tache" id="tache" value="{{ old('tache', $planning->tache) }}" required
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('tache') border-red-500 @enderror">
                    @error('tache')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-500 @enderror">{{ old('description', $planning->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Enregistrer
                    </button>
                    <a href="{{ route('plannings.index') }}" class="rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
