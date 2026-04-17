{{-- resources/views/inscriptions/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier inscription')
@section('header', 'Modifier une inscription')

@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        {{-- Rappel élève --}}
        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg mb-5">
            <div class="w-9 h-9 bg-blue-200 rounded-full flex items-center justify-center font-bold text-blue-800 text-sm">
                {{ strtoupper(substr($inscription->eleve->nom_eleve, 0, 1)) }}
            </div>
            <div>
                <p class="text-sm font-semibold text-blue-800">{{ $inscription->eleve->nom_complet }}</p>
                <p class="text-xs text-blue-600 font-mono">{{ $inscription->eleve->matricule }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('inscriptions.update', $inscription) }}" class="space-y-5">
            @csrf @method('PUT')

            {{-- Année scolaire --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Année scolaire <span class="text-red-500">*</span>
                </label>
                <select name="annee_id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @foreach($annees as $annee)
                        <option value="{{ $annee->annee_id }}"
                            {{ old('annee_id', $inscription->annee_id) == $annee->annee_id ? 'selected' : '' }}>
                            {{ $annee->libelle }} {{ $annee->active ? '✅' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Classe et Série --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Classe <span class="text-red-500">*</span></label>
                    <select name="classe_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}"
                                {{ old('classe_id', $inscription->classe_id) == $classe->classe_id ? 'selected' : '' }}>
                                {{ $classe->nom_classe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Série <span class="text-red-500">*</span></label>
                    <select name="serie_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($series as $serie)
                            <option value="{{ $serie->serie_id }}"
                                {{ old('serie_id', $inscription->serie_id) == $serie->serie_id ? 'selected' : '' }}>
                                {{ $serie->nom_serie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Statut et Frais --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select name="statut"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach(['Inscrit', 'Transféré', 'Abandonné', 'Diplômé'] as $statut)
                            <option value="{{ $statut }}"
                                {{ old('statut', $inscription->statut) === $statut ? 'selected' : '' }}>
                                {{ $statut }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Frais d'inscription (FCFA)</label>
                    <input type="number" name="frais_inscription" min="0" step="500"
                        value="{{ old('frais_inscription', $inscription->frais_inscription) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    💾 Mettre à jour
                </button>
                <a href="{{ route('inscriptions.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection