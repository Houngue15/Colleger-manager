{{-- resources/views/salaires/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier la grille')
@section('header', 'Modifier la grille de salaire')

@section('content')
<div class="py-4 max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

        <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-xl font-bold text-green-700">
                {{ strtoupper(substr($salaire->professeur->nom_prof, 0, 1)) }}
            </div>
            <div>
                <p class="font-bold text-gray-800">{{ $salaire->professeur->nom_complet }}</p>
                <p class="text-sm text-gray-400">{{ $salaire->anneeScolaire->libelle }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('salaires.update', $salaire) }}" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Salaire mensuel brut (FCFA) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="salaire_mensuel"
                        value="{{ old('salaire_mensuel', $salaire->salaire_mensuel) }}"
                        min="1" step="500" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('salaire_mensuel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Indemnités / mois (FCFA)</label>
                    <input type="number" name="indemnites"
                        value="{{ old('indemnites', $salaire->indemnites) }}"
                        min="0" step="500"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea name="observations" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('observations', $salaire->observations) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    💾 Mettre à jour
                </button>
                <a href="{{ route('salaires.show', $salaire) }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection