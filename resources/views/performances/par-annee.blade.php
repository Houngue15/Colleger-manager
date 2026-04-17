{{-- resources/views/performances/par-annee.blade.php --}}
@extends('layouts.app')

@section('title', 'Rapport annuel')
@section('header', 'Rapport annuel de performances')

@section('content')
<div class="py-4 space-y-6">

    {{-- Sélecteur d'année --}}
    <div class="flex items-center justify-between">
        <form method="GET" class="flex gap-2 items-center">
            <label class="text-sm text-gray-600">Année scolaire :</label>
            <select name="annee_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($annees as $a)
                    <option value="{{ $a->annee_id }}" {{ $annee?->annee_id == $a->annee_id ? 'selected' : '' }}>
                        {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                    </option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('performances.index', ['annee_id' => $annee?->annee_id]) }}"
           class="text-sm text-blue-600 hover:underline">← Vue par classe</a>
    </div>

    @if($annee)

    {{-- Titre du rapport --}}
    <div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-xl p-6 text-white">
        <h2 class="text-xl font-bold">📋 Rapport de performances — {{ $annee->libelle }}</h2>
        <p class="text-blue-200 text-sm mt-1">
            Du {{ $annee->date_debut->format('d/m/Y') }} au {{ $annee->date_fin->format('d/m/Y') }}
        </p>
    </div>

    {{-- KPIs globaux --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $statsAnnee['total_inscrits'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves évalués</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $statsAnnee['total_recus'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves admis</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $statsAnnee['taux_reussite'] >= 50 ? 'text-green-600' : 'text-red-500' }}">
                {{ $statsAnnee['taux_reussite'] }}%
            </p>
            <p class="text-sm text-gray-500 mt-1">Taux de réussite global</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $statsAnnee['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                {{ number_format($statsAnnee['moyenne_generale'], 2) }}/20
            </p>
            <p class="text-sm text-gray-500 mt-1">Moyenne générale</p>
        </div>
    </div>

    {{-- Évolution par trimestre --}}
    @if($evolutionParTrimestre->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-base font-semibold text-gray-700 mb-5">📈 Évolution des moyennes par trimestre</h3>
        <div class="flex items-end gap-6 justify-center h-40">
            @foreach($evolutionParTrimestre as $data)
                @php $hauteur = $data['moyenne'] > 0 ? ($data['moyenne'] / 20) * 100 : 0; @endphp
                <div class="flex flex-col items-center gap-2">
                    <span class="text-sm font-bold {{ $data['moyenne'] >= 10 ? 'text-green-600' : 'text-red-500' }}">
                        {{ number_format($data['moyenne'], 2) }}
                    </span>
                    <div class="w-16 rounded-t-lg transition-all
                        {{ $data['moyenne'] >= 14 ? 'bg-green-500' :
                           ($data['moyenne'] >= 10 ? 'bg-blue-500' : 'bg-red-400') }}"
                        style="height: {{ max($hauteur, 4) }}px; min-height: 4px;"></div>
                    <span class="text-xs text-gray-500 text-center">{{ $data['trimestre'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tableau de performances par classe --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-700">🏫 Résultats par classe</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Cycle</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Effectif</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Admis</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Non admis</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Taux réussite</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Moyenne</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @php $bestTaux = $statsParClasse->max('taux_reussite'); @endphp
                @forelse($statsParClasse as $stats)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                @if($stats['taux_reussite'] == $bestTaux && $bestTaux > 0)
                                    <span title="Meilleur taux">🏆</span>
                                @endif
                                <span class="font-semibold text-gray-800">{{ $stats['classe']->nom_classe }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $stats['classe']->cycle }}</td>
                        <td class="px-5 py-3 text-center font-medium">{{ $stats['total_eleves'] }}</td>
                        <td class="px-5 py-3 text-center text-green-700 font-medium">{{ $stats['total_recus'] }}</td>
                        <td class="px-5 py-3 text-center text-red-500">{{ $stats['total_eleves'] - $stats['total_recus'] }}</td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center gap-2 justify-center">
                                <div class="w-20 bg-gray-100 rounded-full h-2">
                                    <div class="h-2 rounded-full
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
                        <td class="px-5 py-3 text-center font-bold
                            {{ $stats['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                            {{ number_format($stats['moyenne_generale'], 2) }}/20
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('performances.par-classe', [$stats['classe'], 'annee_id' => $annee->annee_id]) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium">Détails →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">Aucune donnée disponible.</td>
                    </tr>
                @endforelse
            </tbody>

            {{-- Ligne totaux --}}
            @if($statsParClasse->isNotEmpty())
            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                <tr>
                    <td class="px-5 py-3 font-bold text-gray-700" colspan="2">TOTAL / MOYENNE</td>
                    <td class="px-5 py-3 text-center font-bold text-gray-700">{{ $statsAnnee['total_inscrits'] }}</td>
                    <td class="px-5 py-3 text-center font-bold text-green-700">{{ $statsAnnee['total_recus'] }}</td>
                    <td class="px-5 py-3 text-center font-bold text-red-500">{{ $statsAnnee['total_inscrits'] - $statsAnnee['total_recus'] }}</td>
                    <td class="px-5 py-3 text-center font-bold {{ $statsAnnee['taux_reussite'] >= 50 ? 'text-green-600' : 'text-red-500' }}">
                        {{ $statsAnnee['taux_reussite'] }}%
                    </td>
                    <td class="px-5 py-3 text-center font-bold {{ $statsAnnee['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                        {{ number_format($statsAnnee['moyenne_generale'], 2) }}/20
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    @else
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-10 text-center text-gray-400">
            <p>Sélectionnez une année scolaire pour afficher le rapport.</p>
        </div>
    @endif

</div>
@endsection