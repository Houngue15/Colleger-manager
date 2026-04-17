{{-- resources/views/evaluations/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier évaluation')
@section('header', "Modifier l'évaluation")
@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('evaluations.update', $evaluation) }}" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach(['Interrogation', 'Devoir', 'Composition', 'Examen blanc'] as $type)
                            <option value="{{ $type }}" {{ old('type', $evaluation->type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date_evaluation" value="{{ old('date_evaluation', $evaluation->date_evaluation->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Matière <span class="text-red-500">*</span></label>
                <select name="matiere_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @foreach($matieres as $matiere)
                        <option value="{{ $matiere->matiere_id }}" {{ old('matiere_id', $evaluation->matiere_id) == $matiere->matiere_id ? 'selected' : '' }}>
                            {{ $matiere->nom_matiere }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Classe <span class="text-red-500">*</span></label>
                    <select name="classe_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}" {{ old('classe_id', $evaluation->classe_id) == $classe->classe_id ? 'selected' : '' }}>
                                {{ $classe->nom_classe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Série <span class="text-red-500">*</span></label>
                    <select name="serie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($series as $serie)
                            <option value="{{ $serie->serie_id }}" {{ old('serie_id', $evaluation->serie_id) == $serie->serie_id ? 'selected' : '' }}>
                                {{ $serie->nom_serie }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trimestre <span class="text-red-500">*</span></label>
                    <select name="trimestre_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($trimestres as $trimestre)
                            <option value="{{ $trimestre->trimestre_id }}" {{ old('trimestre_id', $evaluation->trimestre_id) == $trimestre->trimestre_id ? 'selected' : '' }}>
                                {{ $trimestre->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barème</label>
                    <input type="number" name="bareme" value="{{ old('bareme', $evaluation->bareme) }}" min="1" max="20" step="0.5"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea name="observations" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('observations', $evaluation->observations) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    💾 Mettre à jour
                </button>
                <a href="{{ route('evaluations.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection