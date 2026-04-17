{{-- resources/views/emplois-temps/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau créneau')
@section('header', "Ajouter un créneau")

@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('emplois-temps.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jour <span class="text-red-500">*</span></label>
                    <select name="jour" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($jours as $jour)
                            <option value="{{ $jour }}" {{ old('jour') === $jour ? 'selected' : '' }}>{{ $jour }}</option>
                        @endforeach
                    </select>
                    @error('jour') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure début <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_debut" value="{{ old('heure_debut') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('heure_debut') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure fin <span class="text-red-500">*</span></label>
                    <input type="time" name="heure_fin" value="{{ old('heure_fin') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('heure_fin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Classe <span class="text-red-500">*</span></label>
                    <select name="classe_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}" {{ old('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                                {{ $classe->nom_classe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Série <span class="text-red-500">*</span></label>
                    <select name="serie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($series as $serie)
                            <option value="{{ $serie->serie_id }}" {{ old('serie_id') == $serie->serie_id ? 'selected' : '' }}>
                                {{ $serie->nom_serie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Professeur <span class="text-red-500">*</span></label>
                <select name="professeur_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">— Sélectionner un professeur —</option>
                    @foreach($professeurs as $prof)
                        <option value="{{ $prof->professeur_id }}" {{ old('professeur_id') == $prof->professeur_id ? 'selected' : '' }}>
                            {{ $prof->nom_complet }} — {{ $prof->matiere->nom_matiere }}
                        </option>
                    @endforeach
                </select>
                @error('professeur_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Matière <span class="text-red-500">*</span></label>
                    <select name="matiere_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->matiere_id }}" {{ old('matiere_id') == $matiere->matiere_id ? 'selected' : '' }}>
                                {{ $matiere->nom_matiere }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Salle</label>
                    <input type="text" name="salle" value="{{ old('salle') }}"
                        placeholder="Ex: Salle A, Labo..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    ✅ Ajouter le créneau
                </button>
                <a href="{{ route('emplois-temps.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection