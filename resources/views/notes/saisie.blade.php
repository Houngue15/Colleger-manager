{{-- resources/views/notes/saisie.blade.php --}}
@extends('layouts.app')

@section('title', 'Saisie des notes')
@section('header', 'Saisie des notes')

@section('content')
<div class="py-4">

    {{-- Entête évaluation --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-5">
        <div class="flex flex-wrap gap-4 items-center">
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Type</p>
                <p class="text-sm font-bold text-gray-800">{{ $evaluation->type }}</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Matière</p>
                <p class="text-sm font-bold text-gray-800">{{ $evaluation->matiere->nom_matiere }}</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Classe</p>
                <p class="text-sm font-bold text-gray-800">{{ $evaluation->classe->nom_classe }} — {{ $evaluation->serie->nom_serie }}</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Date</p>
                <p class="text-sm font-bold text-gray-800">{{ $evaluation->date_evaluation->format('d/m/Y') }}</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Barème</p>
                <p class="text-sm font-bold text-blue-600">/ {{ $evaluation->bareme }}</p>
            </div>
        </div>
    </div>

    {{-- Formulaire de saisie --}}
    <form method="POST" action="{{ route('notes.enregistrer', $evaluation) }}">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-600">
                    {{ $inscriptions->count() }} élève(s)
                </h3>
                <p class="text-xs text-gray-400">Laisser vide = absent ou non noté</p>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 text-gray-500 font-medium w-8">#</th>
                        <th class="text-left px-5 py-3 text-gray-500 font-medium">Élève</th>
                        <th class="text-left px-5 py-3 text-gray-500 font-medium w-36">Note / {{ $evaluation->bareme }}</th>
                        <th class="text-left px-5 py-3 text-gray-500 font-medium">Appréciation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($inscriptions as $i => $inscription)
                        @php $noteExistante = $notesExistantes[$inscription->eleve_id] ?? null; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-gray-800">{{ $inscription->eleve->nom_complet }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $inscription->eleve->matricule }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <input type="number"
                                    name="notes[{{ $inscription->eleve_id }}][sur_20]"
                                    value="{{ old("notes.{$inscription->eleve_id}.sur_20", $noteExistante) }}"
                                    min="0" max="{{ $evaluation->bareme }}" step="0.25"
                                    class="w-28 border border-gray-300 rounded-lg px-3 py-1.5 text-sm text-center
                                           focus:outline-none focus:ring-2 focus:ring-blue-400
                                           @if($noteExistante !== null) bg-green-50 border-green-300 @endif">
                            </td>
                            <td class="px-5 py-3">
                                <input type="text"
                                    name="notes[{{ $inscription->eleve_id }}][appreciation]"
                                    value="{{ old("notes.{$inscription->eleve_id}.appreciation") }}"
                                    placeholder="Commentaire..."
                                    class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex gap-3 mt-4">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                💾 Enregistrer toutes les notes
            </button>
            <a href="{{ route('evaluations.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection