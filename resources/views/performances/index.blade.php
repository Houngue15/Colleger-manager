{{-- resources/views/performances/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Performances')
@section('header', 'Performances scolaires')

@section('content')
<div class="py-4 space-y-6">

    {{-- Sélecteur d'année --}}
    <form method="GET" class="flex items-center gap-3">
        <label class="text-sm font-medium text-gray-700">Année scolaire :</label>
        <select name="annee_id" onchange="this.form.submit()"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            @foreach($annees as $a)
                <option value="{{ $a->annee_id }}" {{ $annee?->annee_id == $a->annee_id ? 'selected' : '' }}>
                    {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                </option>
            @endforeach
        </select>
        <a href="{{ route('performances.par-annee', ['annee_id' => $annee?->annee_id]) }}"
           class="ml-auto bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
            📊 Rapport annuel complet
        </a>
    </form>

    @if($annee)

    {{-- Stats globales --}}
    @php
        $totalEleves  = $performancesParClasse->sum('total_eleves');
        $totalRecus   = $performancesParClasse->sum('total_recus');
        $tauxGlobal   = $totalEleves > 0 ? round(($totalRecus / $totalEleves) * 100, 1) : 0;
        $moyGlobale   = $performancesParClasse->avg('moyenne_generale');
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $totalEleves }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves évalués</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $totalRecus }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves admis (moy ≥ 10)</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $tauxGlobal >= 50 ? 'text-green-600' : 'text-red-500' }}">
                {{ $tauxGlobal }}%
            </p>
            <p class="text-sm text-gray-500 mt-1">Taux de réussite global</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $moyGlobale >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                {{ number_format($moyGlobale, 2) }}/20
            </p>
            <p class="text-sm text-gray-500 mt-1">Moyenne générale</p>
        </div>
    </div>

    {{-- Tableau comparatif par classe --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-base font-semibold text-gray-700">📊 Comparatif par classe — {{ $annee->libelle }}</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Élèves</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Admis</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Taux de réussite</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Moyenne générale</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Appréciation</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($performancesParClasse as $stats)
                    <tr class="hover:bg-gray-50 transition {{ $stats['meilleure_classe'] ? 'bg-green-50' : '' }}">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                @if($stats['meilleure_classe'])
                                    <span title="Meilleure classe">🏆</span>
                                @endif
                                <span class="font-semibold text-gray-800">{{ $stats['classe']->nom_classe }}</span>
                                <span class="text-xs text-gray-400">Cycle {{ $stats['classe']->cycle }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-center font-medium text-gray-700">{{ $stats['total_eleves'] }}</td>
                        <td class="px-5 py-3 text-center text-green-700 font-medium">{{ $stats['total_recus'] }}</td>
                        <td class="px-5 py-3 text-center">
                            {{-- Barre de progression --}}
                            <div class="flex items-center gap-2 justify-center">
                                <div class="w-24 bg-gray-100 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all
                                        {{ $stats['taux_reussite'] >= 75 ? 'bg-green-500' :
                                           ($stats['taux_reussite'] >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
                                        style="width: {{ $stats['taux_reussite'] }}%"></div>
                                </div>
                                <span class="text-sm font-semibold
                                    {{ $stats['taux_reussite'] >= 75 ? 'text-green-600' :
                                       ($stats['taux_reussite'] >= 50 ? 'text-amber-600' : 'text-red-500') }}">
                                    {{ $stats['taux_reussite'] }}%
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="text-lg font-bold
                                {{ $stats['moyenne_generale'] >= 14 ? 'text-green-600' :
                                   ($stats['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500') }}">
                                {{ number_format($stats['moyenne_generale'], 2) }}
                            </span>
                            <span class="text-gray-400 text-xs">/20</span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            @php
                                $moy = $stats['moyenne_generale'];
                                $mention = match(true) {
                                    $moy >= 16 => ['Très Bien', 'bg-green-100 text-green-700'],
                                    $moy >= 14 => ['Bien', 'bg-emerald-100 text-emerald-700'],
                                    $moy >= 12 => ['Assez Bien', 'bg-blue-100 text-blue-700'],
                                    $moy >= 10 => ['Passable', 'bg-amber-100 text-amber-700'],
                                    default    => ['Insuffisant', 'bg-red-100 text-red-700'],
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $mention[1] }}">
                                {{ $mention[0] }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('performances.par-classe', [$stats['classe'], 'annee_id' => $annee->annee_id]) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium whitespace-nowrap">
                                Détails →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">📭</p>
                            <p>Aucune donnée disponible pour cette année.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @else
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-10 text-center text-gray-400">
            <p class="text-4xl mb-2">📅</p>
            <p>Sélectionnez une année scolaire pour afficher les performances.</p>
        </div>
    @endif

</div>
@endsection