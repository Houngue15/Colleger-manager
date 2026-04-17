{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('header', 'Tableau de bord')

@section('content')
<div class="py-4 space-y-6">

    {{-- ── Cartes statistiques ────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <x-stat-card
            label="Élèves inscrits"
            :value="$stats['total_inscrits']"
            icon="👨‍🎓"
            color="blue"
            :href="route('eleves.index')" />

        <x-stat-card
            label="Total élèves"
            :value="$stats['total_eleves']"
            icon="🏫"
            color="indigo"
            :href="route('eleves.index')" />

        <x-stat-card
            label="Professeurs"
            :value="$stats['total_professeurs']"
            icon="👨‍🏫"
            color="green"
            :href="route('professeurs.index')" />

        <x-stat-card
            label="Évaluations"
            :value="$stats['total_evaluations']"
            icon="📝"
            color="amber"
            :href="route('evaluations.index')" />
    </div>

    {{-- ── Ligne 2 : répartition + dernières inscriptions ─────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Répartition par classe --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">
                📊 Élèves par classe
                @if($anneeActive)
                    <span class="text-xs font-normal text-gray-400 ml-1">({{ $anneeActive->libelle }})</span>
                @endif
            </h3>
            @forelse($repartitionClasses as $item)
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-16 text-sm font-medium text-gray-600">{{ $item['classe'] }}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                        @php $pct = $stats['total_inscrits'] > 0 ? ($item['total'] / $stats['total_inscrits']) * 100 : 0; @endphp
                        <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 w-8 text-right">{{ $item['total'] }}</span>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Aucune inscription cette année.</p>
            @endforelse
        </div>

        {{-- Répartition Filles / Garçons --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">⚧ Répartition par sexe</h3>
            @php
                $garcons = $repartitionSexe['Masculin'] ?? 0;
                $filles  = $repartitionSexe['Féminin'] ?? 0;
                $total   = $garcons + $filles;
                $pctG    = $total > 0 ? round(($garcons / $total) * 100) : 0;
                $pctF    = $total > 0 ? round(($filles / $total) * 100) : 0;
            @endphp
            <div class="flex gap-4 mb-4">
                <div class="flex-1 bg-blue-50 rounded-xl p-4 text-center">
                    <p class="text-3xl font-bold text-blue-600">{{ $garcons }}</p>
                    <p class="text-sm text-gray-500 mt-1">👦 Garçons</p>
                    <p class="text-xs text-blue-400 font-medium">{{ $pctG }}%</p>
                </div>
                <div class="flex-1 bg-pink-50 rounded-xl p-4 text-center">
                    <p class="text-3xl font-bold text-pink-500">{{ $filles }}</p>
                    <p class="text-sm text-gray-500 mt-1">👧 Filles</p>
                    <p class="text-xs text-pink-400 font-medium">{{ $pctF }}%</p>
                </div>
            </div>
            <div class="flex rounded-full overflow-hidden h-4">
                <div class="bg-blue-500 h-4 transition-all" style="width: {{ $pctG }}%"></div>
                <div class="bg-pink-400 h-4 transition-all" style="width: {{ $pctF }}%"></div>
            </div>
        </div>
    </div>

    {{-- ── Ligne 3 : dernières inscriptions + prochaines évaluations ───── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Dernières inscriptions --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-700">📋 Dernières inscriptions</h3>
                <a href="{{ route('inscriptions.index') }}" class="text-xs text-blue-600 hover:underline">Voir tout</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($dernieresInscriptions as $inscription)
                    <div class="flex items-center gap-3 py-2.5">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-sm font-bold text-blue-700">
                            {{ strtoupper(substr($inscription->eleve->nom_eleve, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $inscription->eleve->nom_complet }}</p>
                            <p class="text-xs text-gray-400">{{ $inscription->classe->nom_classe }} — {{ $inscription->serie->nom_serie }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $inscription->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm py-2">Aucune inscription récente.</p>
                @endforelse
            </div>
        </div>

        {{-- Prochaines évaluations --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-700">📅 Prochaines évaluations</h3>
                <a href="{{ route('evaluations.index') }}" class="text-xs text-blue-600 hover:underline">Voir tout</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($prochainesEvaluations as $evaluation)
                    <div class="flex items-center gap-3 py-2.5">
                        <div class="w-2 h-2 rounded-full bg-amber-400 mt-0.5 flex-shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800">
                                {{ $evaluation->type }} — {{ $evaluation->matiere->nom_matiere }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $evaluation->classe->nom_classe }}</p>
                        </div>
                        <span class="text-xs font-medium text-amber-600">
                            {{ $evaluation->date_evaluation->format('d/m/Y') }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm py-2">Aucune évaluation prévue.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
