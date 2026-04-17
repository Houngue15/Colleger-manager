{{-- resources/views/eleves/show.blade.php --}}
@extends('layouts.app')

@section('title', $eleve->nom_complet)
@section('header', 'Fiche élève')

@section('content')
<div class="py-4 space-y-5">

    {{-- Entête de la fiche --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start gap-5">

            {{-- Avatar / Photo --}}
            <div class="flex-shrink-0">
                @if($eleve->photo)
                    <img src="{{ asset('storage/' . $eleve->photo) }}"
                         alt="{{ $eleve->nom_complet }}"
                         class="w-20 h-20 rounded-xl object-cover border-2 border-gray-100">
                @else
                    <div class="w-20 h-20 bg-blue-100 rounded-xl flex items-center justify-center text-3xl font-bold text-blue-700">
                        {{ strtoupper(substr($eleve->nom_eleve, 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Infos principales --}}
            <div class="flex-1">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $eleve->nom_complet }}</h2>
                        <p class="text-gray-500 text-sm mt-0.5">Matricule : <span class="font-mono font-semibold">{{ $eleve->matricule }}</span></p>
                    </div>
                    <div class="flex gap-2">
                        @permission('edit')
                        <a href="{{ route('eleves.edit', $eleve) }}"
                           class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-4 py-1.5 rounded-lg text-sm transition">
                            ✏️ Modifier
                        </a>
                        @endpermission
                        <a href="{{ route('notes.releve', $eleve) }}"
                           class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-4 py-1.5 rounded-lg text-sm transition">
                            📊 Voir les notes
                        </a>
                    </div>
                </div>

                @if($inscriptionCourante)
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            ✅ Inscrit en {{ $inscriptionCourante->classe->nom_classe }}
                        </span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                            Série {{ $inscriptionCourante->serie->nom_serie }}
                        </span>
                    </div>
                @else
                    <span class="mt-3 inline-block px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-sm">
                        ⚠️ Non inscrit cette année
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Détails personnels --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">👤 Informations personnelles</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Sexe</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->sexe === 'Masculin' ? '👦' : '👧' }} {{ $eleve->sexe }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Date de naissance</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->date_naissance->format('d/m/Y') }} ({{ $eleve->age }} ans)</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Lieu de naissance</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->lieu_naissance }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Adresse</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->adresse }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">👨‍👧 Tuteur</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Nom du tuteur</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->tuteur ?? '—' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Téléphone</dt>
                    <dd class="font-medium text-gray-800">{{ $eleve->telephone_tuteur ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Historique des inscriptions --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-gray-700">📋 Historique des inscriptions</h3>
            @permission('create')
            <a href="{{ route('inscriptions.create', ['eleve_id' => $eleve->eleve_id]) }}"
               class="text-sm text-blue-600 hover:underline">+ Nouvelle inscription</a>
            @endpermission
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Année</th>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Classe</th>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Série</th>
                        <th class="text-left px-4 py-2 text-gray-500 font-medium">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($eleve->inscriptions as $ins)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 font-medium">{{ $ins->anneeScolaire->libelle }}</td>
                            <td class="px-4 py-2">{{ $ins->classe->nom_classe }}</td>
                            <td class="px-4 py-2 text-gray-500">{{ $ins->serie->nom_serie }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $ins->statut === 'Inscrit' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $ins->statut }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-400">Aucune inscription.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection