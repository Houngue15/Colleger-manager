{{-- resources/views/evaluations/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle évaluation')
@section('header', 'Créer une évaluation')

@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('evaluations.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach(['Interrogation', 'Devoir', 'Composition', 'Examen blanc'] as $type)
                            <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date_evaluation" value="{{ old('date_evaluation') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('date_evaluation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Matière <span class="text-red-500">*</span></label>
                <select name="matiere_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">— Sélectionner —</option>
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->matiere_id }}" {{ old('matiere_id') == $matiere->matiere_id ? 'selected' : '' }}>
                            {{ $matiere->nom_matiere }}
                        </option>
                    @endforeach
                </select>
                @error('matiere_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                    @error('classe_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                    @error('serie_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trimestre <span class="text-red-500">*</span></label>
                    <select name="trimestre_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($trimestres as $trimestre)
                            <option value="{{ $trimestre->trimestre_id }}" {{ old('trimestre_id') == $trimestre->trimestre_id ? 'selected' : '' }}>
                                {{ $trimestre->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('trimestre_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barème</label>
                    <input type="number" name="bareme" value="{{ old('bareme', 20) }}" min="1" max="20" step="0.5"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea name="observations" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="Informations supplémentaires...">{{ old('observations') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    ✅ Créer et saisir les notes
                </button>
                <a href="{{ route('evaluations.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection