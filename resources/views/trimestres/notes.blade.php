{{-- resources/views/trimestres/notes.blade.php --}}
@extends('layouts.app')
@section('title', 'Notes & Performances — ' . $trimestre->nom)
@section('header', $trimestre->nom . ' — ' . $annee->libelle)

@section('content')
<div class="py-4 space-y-5">

    {{-- ── Sélecteurs ─────────────────────────────────────────────────────── --}}
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Année scolaire</label>
            <select name="annee_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($annees as $a)
                    <option value="{{ $a->annee_id }}" {{ $annee->annee_id == $a->annee_id ? 'selected' : '' }}>
                        {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Trimestre</label>
            <select name="trimestre_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($trimestres as $t)
                    <option value="{{ $t->trimestre_id }}" {{ $trimestre->trimestre_id == $t->trimestre_id ? 'selected' : '' }}>
                        {{ $t->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Classe</label>
            <select name="classe_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les classes</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->classe_id }}" {{ request('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                        {{ $classe->nom_classe }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- ── KPIs du trimestre ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['total_eleves'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Élèves évalués</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-green-600">{{ $stats['total_admis'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Admis (moy ≥ 10)</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $stats['taux_reussite'] >= 50 ? 'text-green-600' : 'text-red-500' }}">
                {{ $stats['taux_reussite'] }}%
            </p>
            <p class="text-xs text-gray-500 mt-1">Taux de réussite</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-3xl font-bold {{ $stats['moyenne_generale'] >= 10 ? 'text-blue-600' : 'text-red-500' }}">
                {{ number_format($stats['moyenne_generale'], 2) }}/20
            </p>
            <p class="text-xs text-gray-500 mt-1">Moyenne générale</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Classement des élèves ──────────────────────────────────────── --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">🏅 Classement des élèves</h3>
                <span class="text-xs text-gray-400">{{ count($classement) }} élève(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-center px-3 py-3 text-gray-500 font-medium w-12">Rang</th>
                            <th class="text-left px-4 py-3 text-gray-500 font-medium">Élève</th>
                            <th class="text-center px-3 py-3 text-gray-500 font-medium">Classe</th>
                            @foreach($matieres as $matiere)
                                <th class="text-center px-2 py-3 text-gray-500 font-medium text-xs whitespace-nowrap"
                                    title="{{ $matiere->nom_matiere }}">
                                    {{ \Str::limit($matiere->nom_matiere, 8) }}
                                </th>
                            @endforeach
                            <th class="text-center px-4 py-3 text-gray-500 font-medium">Moy.</th>
                            <th class="text-left px-3 py-3 text-gray-500 font-medium">Mention</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($classement as $rang => $item)
                            <tr class="hover:bg-gray-50 {{ $rang < 3 ? 'bg-amber-50' : '' }}">
                                <td class="px-3 py-3 text-center">
                                    @if($rang === 0)     🥇
                                    @elseif($rang === 1) 🥈
                                    @elseif($rang === 2) 🥉
                                    @else
                                        <span class="text-gray-400 text-xs font-mono">{{ $rang + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('eleves.show', $item['eleve']) }}"
                                       class="font-medium text-gray-800 hover:text-blue-600 text-sm">
                                        {{ $item['eleve']->nom_complet }}
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-center text-xs text-gray-500">
                                    {{ $item['classe'] }}
                                </td>
                                @foreach($matieres as $matiere)
                                    <td class="px-2 py-3 text-center text-xs">
                                        @php $note = $item['notes'][$matiere->matiere_id] ?? null; @endphp
                                        @if($note !== null)
                                            <span class="{{ $note >= 10 ? 'text-green-600' : 'text-red-500' }} font-semibold">
                                                {{ number_format($note, 1) }}
                                            </span>
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-4 py-3 text-center">
                                    <span class="text-base font-bold {{ $item['moyenne'] >= 10 ? 'text-green-600' : 'text-red-500' }}">
                                        {{ number_format($item['moyenne'], 2) }}
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    @php
                                        $m = $item['moyenne'];
                                        [$label, $cls] = match(true) {
                                            $m >= 16 => ['Très Bien',  'bg-green-100 text-green-700'],
                                            $m >= 14 => ['Bien',       'bg-emerald-100 text-emerald-700'],
                                            $m >= 12 => ['Assez Bien', 'bg-blue-100 text-blue-700'],
                                            $m >= 10 => ['Passable',   'bg-amber-100 text-amber-700'],
                                            default  => ['Insuffisant','bg-red-100 text-red-700'],
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ $label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 4 + count($matieres) }}" class="px-5 py-8 text-center text-gray-400">
                                    <p class="text-3xl mb-2">📭</p>
                                    <p>Aucune note enregistrée pour ce trimestre.</p>
                                    <a href="{{ route('evaluations.create') }}" class="text-blue-600 text-sm hover:underline mt-1 inline-block">
                                        Créer des évaluations
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Performances par matière ────────────────────────────────────── --}}
        <div class="space-y-4">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">📚 Moyennes par matière</h3>
                @forelse($moyennesParMatiere as $item)
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-medium text-gray-700 truncate max-w-32" title="{{ $item['matiere'] }}">
                                {{ $item['matiere'] }}
                            </span>
                            <span class="text-xs font-bold ml-2 flex-shrink-0 {{ $item['moyenne'] >= 10 ? 'text-green-600' : 'text-red-500' }}">
                                {{ number_format($item['moyenne'], 2) }}/20
                            </span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full transition-all
                                {{ $item['moyenne'] >= 14 ? 'bg-green-500' : ($item['moyenne'] >= 10 ? 'bg-blue-500' : 'bg-red-400') }}"
                                style="width: {{ ($item['moyenne'] / 20) * 100 }}%">
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $item['nb_notes'] }} note(s)</p>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Aucune donnée.</p>
                @endforelse
            </div>

            {{-- Distribution des mentions --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">📊 Distribution des mentions</h3>
                @php
                    $mentions = [
                        ['label' => 'Très Bien',  'min' => 16, 'cls' => 'bg-green-500'],
                        ['label' => 'Bien',        'min' => 14, 'cls' => 'bg-emerald-400'],
                        ['label' => 'Assez Bien',  'min' => 12, 'cls' => 'bg-blue-400'],
                        ['label' => 'Passable',    'min' => 10, 'cls' => 'bg-amber-400'],
                        ['label' => 'Insuffisant', 'min' => 0,  'cls' => 'bg-red-400'],
                    ];
                    $total = count($classement);
                @endphp
                @foreach($mentions as $mention)
                    @php
                        $count = collect($classement)->filter(function($item) use ($mention, $mentions) {
                            $idx = array_search($mention, $mentions);
                            $max = $idx > 0 ? $mentions[$idx - 1]['min'] : 20;
                            return $item['moyenne'] >= $mention['min'] && $item['moyenne'] < $max;
                        })->count();
                        $pct = $total > 0 ? round(($count / $total) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs text-gray-600 w-24 flex-shrink-0">{{ $mention['label'] }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $mention['cls'] }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 w-8 text-right flex-shrink-0">{{ $count }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Liens bulletins --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-xs font-semibold text-blue-700 mb-2">📄 Bulletins PDF</p>
                <a href="{{ route('bulletins.index') }}"
                   class="text-xs text-blue-600 hover:underline block">
                    → Générer les bulletins de ce trimestre
                </a>
            </div>

        </div>
    </div>

</div>
@endsection