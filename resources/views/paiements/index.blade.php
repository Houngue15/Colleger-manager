{{-- resources/views/paiements/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Comptabilité')
@section('header', 'Gestion des paiements')

@section('content')
<div class="py-4 space-y-5">

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total attendu</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_attendu'], 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400">FCFA</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total perçu</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($stats['total_percu'], 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400">FCFA</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Restant dû</p>
            <p class="text-2xl font-bold text-red-500">{{ number_format($stats['total_restant'], 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400">FCFA</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Taux de recouvrement</p>
            <p class="text-2xl font-bold {{ $stats['taux_recouvrement'] >= 75 ? 'text-green-600' : ($stats['taux_recouvrement'] >= 50 ? 'text-amber-500' : 'text-red-500') }}">
                {{ $stats['taux_recouvrement'] }}%
            </p>
            <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                <div class="h-1.5 rounded-full bg-blue-500" style="width:{{ $stats['taux_recouvrement'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="flex flex-wrap gap-3 items-end justify-between">
        <form method="GET" class="flex flex-wrap gap-2 items-end">
            <select name="annee_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($annees as $a)
                    <option value="{{ $a->annee_id }}" {{ $annee?->annee_id == $a->annee_id ? 'selected' : '' }}>
                        {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                    </option>
                @endforeach
            </select>
            <select name="type_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Tous les types</option>
                @foreach($types as $t)
                    <option value="{{ $t->type_id }}" {{ request('type_id') == $t->type_id ? 'selected' : '' }}>{{ $t->libelle }}</option>
                @endforeach
            </select>
            <select name="statut" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Tous les statuts</option>
                <option value="solde"    {{ request('statut')=='solde'    ? 'selected' : '' }}>✅ Soldé</option>
                <option value="partiel"  {{ request('statut')=='partiel'  ? 'selected' : '' }}>🔶 Partiel</option>
                <option value="non_paye" {{ request('statut')=='non_paye' ? 'selected' : '' }}>❌ Non payé</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nom élève / prof..."
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-48">
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">🔍</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('compta.types') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">⚙️ Types</a>
            <a href="{{ route('compta.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">➕ Nouvelle contribution</a>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Bénéficiaire</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Type</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Total</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Payé</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Restant</th>
                    <th class="text-center px-4 py-3 text-gray-500 font-medium">Avancement</th>
                    <th class="text-center px-4 py-3 text-gray-500 font-medium">Statut</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($contributions as $c)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                                    {{ $c->eleve_id ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                                    {{ strtoupper(substr($c->nom_payeur, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $c->nom_payeur }}</p>
                                    <p class="text-xs text-gray-400">
                                        {{ $c->eleve_id ? '👨‍🎓 Élève' : '👨‍🏫 Professeur' }} • {{ $c->anneeScolaire->libelle }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $c->type->libelle }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800">{{ number_format($c->montant_total, 0, ',', ' ') }}</td>
                        <td class="px-4 py-3 text-right text-green-600 font-semibold">{{ number_format($c->montant_paye, 0, ',', ' ') }}</td>
                        <td class="px-4 py-3 text-right font-semibold {{ $c->montant_restant > 0 ? 'text-red-500' : 'text-gray-300' }}">
                            {{ number_format($c->montant_restant, 0, ',', ' ') }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-2 min-w-16">
                                    <div class="h-2 rounded-full {{ $c->est_solde ? 'bg-green-500' : 'bg-blue-500' }}"
                                         style="width:{{ $c->pourcentage_paie }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 w-8 text-right flex-shrink-0">{{ $c->pourcentage_paie }}%</span>
                            </div>
                            <p class="text-xs text-gray-400 text-center mt-0.5">
                                {{ $c->paiements->count() }}/{{ $c->nb_tranches }} tranche(s)
                            </p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @php
                                [$label, $cls] = match($c->statut) {
                                    'Soldé'   => ['✅ Soldé',    'bg-green-100 text-green-700'],
                                    'Partiel' => ['🔶 Partiel',  'bg-amber-100 text-amber-700'],
                                    default   => ['❌ Non payé', 'bg-red-100 text-red-600'],
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">{{ $label }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('compta.show', $c) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium whitespace-nowrap">Détail →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">💰</p>
                            <p>Aucune contribution enregistrée pour cette période.</p>
                            <a href="{{ route('compta.create') }}" class="text-blue-600 hover:underline text-sm mt-1 inline-block">
                                Créer la première →
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($contributions->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $contributions->links() }}</div>
        @endif
    </div>

</div>
@endsection