{{-- resources/views/performances/par-classe.blade.php --}}
@extends('layouts.app')

@section('title', 'Performances — ' . $classe->nom_classe)
@section('header', 'Performances — ' . $classe->nom_classe)

@section('content')
<div class="py-4 space-y-6">

    {{-- Filtres --}}
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" class="flex gap-2 items-center">
            <label class="text-sm text-gray-600">Année :</label>
            <select name="annee_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($annees as $a)
                    <option value="{{ $a->annee_id }}" {{ $annee?->annee_id == $a->annee_id ? 'selected' : '' }}>
                        {{ $a->libelle }}
                    </option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('performances.index', ['annee_id' => $annee?->annee_id]) }}"
           class="text-sm text-blue-600 hover:underline ml-auto">← Retour comparatif</a>
    </div>

    @if($annee)

    {{-- Carte stats globales de la classe --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $statsClasse['total_eleves'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves inscrits</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $statsClasse['total_recus'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Élèves admis</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $statsClasse['taux_reussite'] >= 50 ? 'text-green-600' : 'text-red-500' }}">
                {{ $statsClasse['taux_reussite'] }}%
            </p>
            <p class="text-sm text-gray-500 mt-1">Taux de réussite</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $statsClasse['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                {{ number_format($statsClasse['moyenne_generale'], 2) }}/20
            </p>
            <p class="text-sm text-gray-500 mt-1">Moyenne de classe</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Classement des élèves --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-700">🏅 Classement des élèves</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-center px-3 py-3 text-gray-500 font-medium w-10">Rang</th>
                        <th class="text-left px-4 py-3 text-gray-500 font-medium">Élève</th>
                        @foreach($trimestres as $trimestre)
                            <th class="text-center px-3 py-3 text-gray-500 font-medium text-xs">T{{ $trimestre->numero }}</th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-gray-500 font-medium">Moy.</th>
                        <th class="text-left px-4 py-3 text-gray-500 font-medium">Mention</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($eleveStats as $rang => $stats)
                        <tr class="hover:bg-gray-50 {{ $rang < 3 ? 'bg-amber-50' : '' }}">
                            <td class="px-3 py-3 text-center">
                                @if($rang === 0) <span class="text-lg">🥇</span>
                                @elseif($rang === 1) <span class="text-lg">🥈</span>
                                @elseif($rang === 2) <span class="text-lg">🥉</span>
                                @else <span class="text-gray-400 font-mono text-xs">{{ $rang + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('eleves.show', $stats['eleve']) }}"
                                   class="font-medium text-gray-800 hover:text-blue-600 text-sm">
                                    {{ $stats['eleve']->nom_complet }}
                                </a>
                            </td>
                            @foreach($trimestres as $trimestre)
                                <td class="px-3 py-3 text-center text-xs">
                                    @php $moy = $stats['moyennes'][$trimestre->trimestre_id] ?? 0; @endphp
                                    @if($moy > 0)
                                        <span class="{{ $moy >= 10 ? 'text-green-600' : 'text-red-500' }} font-semibold">
                                            {{ number_format($moy, 1) }}
                                        </span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-center">
                                <span class="font-bold text-base {{ $stats['moyenne_generale'] >= 10 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ number_format($stats['moyenne_generale'], 2) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $moy = $stats['moyenne_generale'];
                                    [$label, $cls] = match(true) {
                                        $moy >= 16 => ['Très Bien', 'bg-green-100 text-green-700'],
                                        $moy >= 14 => ['Bien', 'bg-emerald-100 text-emerald-700'],
                                        $moy >= 12 => ['Assez Bien', 'bg-blue-100 text-blue-700'],
                                        $moy >= 10 => ['Passable', 'bg-amber-100 text-amber-700'],
                                        default    => ['Insuffisant', 'bg-red-100 text-red-700'],
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ $label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="px-5 py-6 text-center text-gray-400">Aucune note enregistrée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Moyennes par matière --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-semibold text-gray-700 mb-4">📚 Moyennes par matière</h3>
            @forelse($moyennesParMatiere as $item)
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">{{ $item['matiere'] }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400">coeff. {{ $item['coefficient'] }}</span>
                            <span class="text-sm font-bold {{ $item['moyenne'] >= 10 ? 'text-green-600' : 'text-red-500' }}">
                                {{ number_format($item['moyenne'], 2) }}/20
                            </span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="h-2 rounded-full transition-all
                            {{ $item['moyenne'] >= 14 ? 'bg-green-500' :
                               ($item['moyenne'] >= 10 ? 'bg-blue-500' : 'bg-red-400') }}"
                            style="width: {{ ($item['moyenne'] / 20) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item['nb_evals'] }} évaluation(s)</p>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Aucune note disponible.</p>
            @endforelse
        </div>

    </div>

    @else
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-10 text-center text-gray-400">
            <p>Sélectionnez une année scolaire.</p>
        </div>
    @endif

</div>
@endsection