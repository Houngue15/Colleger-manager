{{-- resources/views/professeurs/show.blade.php --}}
@extends('layouts.app')

@section('title', $professeur->nom_complet)
@section('header', 'Fiche professeur')

@section('content')
<div class="py-4 space-y-5 max-w-3xl">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl font-bold text-green-700">
                    {{ strtoupper(substr($professeur->nom_prof, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $professeur->nom_complet }}</h2>
                    <p class="text-sm text-blue-600 font-medium">📚 {{ $professeur->matiere->nom_matiere }}</p>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $professeur->email }}</p>
                </div>
            </div>
            @role('Admin,Censeur')
            <a href="{{ route('professeurs.edit', $professeur) }}"
               class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-4 py-1.5 rounded-lg text-sm transition">
                ✏️ Modifier
            </a>
            @endrole
        </div>

        <dl class="grid grid-cols-2 gap-4 mt-5 text-sm">
            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Téléphone</dt>
                <dd class="font-medium text-gray-800">📞 {{ $professeur->telephone }}</dd>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Sexe</dt>
                <dd class="font-medium text-gray-800">{{ $professeur->sexe }}</dd>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Matière</dt>
                <dd class="font-medium text-gray-800">{{ $professeur->matiere->nom_matiere }}</dd>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Coefficient</dt>
                <dd class="font-medium text-gray-800">{{ $professeur->matiere->coefficient }}</dd>
            </div>
        </dl>
    </div>

    {{-- Emploi du temps du professeur --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-4">🗓️ Créneaux dans l'emploi du temps</h3>
        @forelse($professeur->emploisTemps as $creneau)
            <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                <span class="w-24 text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded text-center">{{ $creneau->jour }}</span>
                <span class="text-sm text-gray-600">{{ $creneau->heure_debut }} – {{ $creneau->heure_fin }}</span>
                <span class="text-sm text-gray-800 font-medium">{{ $creneau->classe->nom_classe }}</span>
                <span class="text-xs text-gray-400">{{ $creneau->serie->nom_serie }}</span>
                @if($creneau->salle)
                    <span class="text-xs text-gray-400 ml-auto">🏫 {{ $creneau->salle }}</span>
                @endif
            </div>
        @empty
            <p class="text-gray-400 text-sm">Aucun créneau assigné.</p>
        @endforelse
    </div>

    <a href="{{ route('professeurs.index') }}"
       class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm transition">
        ← Retour à la liste
    </a>
</div>
@endsection