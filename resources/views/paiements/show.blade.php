{{-- resources/views/paiements/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Contribution — ' . $contribution->nom_payeur)
@section('header', 'Détail de la contribution')

@section('content')
<div class="py-4 space-y-5">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Infos contribution ─────────────────────────────────────────── --}}
        <div class="lg:col-span-1 space-y-4">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold flex-shrink-0
                        {{ $contribution->eleve_id ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                        {{ strtoupper(substr($contribution->nom_payeur, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-base">{{ $contribution->nom_payeur }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $contribution->eleve_id ? '👨‍🎓 Élève' : '👨‍🏫 Professeur' }}
                        </p>
                    </div>
                </div>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Type</span>
                        <span class="font-medium text-gray-800">{{ $contribution->type->libelle }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Année scolaire</span>
                        <span class="font-medium text-gray-800">{{ $contribution->anneeScolaire->libelle }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tranches prévues</span>
                        <span class="font-medium text-gray-800">{{ $contribution->nb_tranches }}</span>
                    </div>
                    @if($contribution->observations)
                        <div class="pt-2 border-t border-gray-100">
                            <p class="text-gray-500 text-xs mb-1">Observations</p>
                            <p class="text-gray-700 text-xs italic">{{ $contribution->observations }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Résumé financier --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-3">
                <h3 class="text-sm font-semibold text-gray-700">💰 Résumé financier</h3>

                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500">Total attendu</span>
                        <span class="font-bold text-gray-800">{{ number_format($contribution->montant_total, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500">Déjà payé</span>
                        <span class="font-bold text-green-600">{{ number_format($contribution->montant_paye, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-gray-500">Restant dû</span>
                        <span class="font-bold {{ $contribution->montant_restant > 0 ? 'text-red-500' : 'text-gray-400' }}">
                            {{ number_format($contribution->montant_restant, 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3">
                        <div class="h-3 rounded-full transition-all {{ $contribution->est_solde ? 'bg-green-500' : 'bg-blue-500' }}"
                             style="width:{{ $contribution->pourcentage_paie }}%"></div>
                    </div>
                    <p class="text-center text-xs text-gray-500 mt-1">{{ $contribution->pourcentage_paie }}% payé</p>
                </div>

                @php
                    [$label, $cls] = match($contribution->statut) {
                        'Soldé'   => ['✅ Contribution soldée',  'bg-green-100 text-green-700 border-green-200'],
                        'Partiel' => ['🔶 Paiement partiel',     'bg-amber-100 text-amber-700 border-amber-200'],
                        default   => ['❌ Aucun paiement',        'bg-red-100 text-red-600 border-red-200'],
                    };
                @endphp
                <div class="text-center py-2 px-3 rounded-lg border text-sm font-medium {{ $cls }}">
                    {{ $label }}
                </div>
            </div>

        </div>

        {{-- ── Tranches & Paiements ────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Tableau des tranches --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700">📅 Suivi des tranches</h3>
                    @if(!$contribution->est_solde)
                        <button onclick="document.getElementById('form-paiement').classList.toggle('hidden')"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-xs font-medium transition">
                            ➕ Enregistrer un paiement
                        </button>
                    @endif
                </div>

                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-center px-4 py-3 text-gray-500 font-medium w-20">Tranche</th>
                            <th class="text-right px-4 py-3 text-gray-500 font-medium">Montant attendu</th>
                            <th class="text-right px-4 py-3 text-gray-500 font-medium">Montant versé</th>
                            <th class="text-center px-4 py-3 text-gray-500 font-medium">Date</th>
                            <th class="text-center px-4 py-3 text-gray-500 font-medium">Mode</th>
                            <th class="text-left px-4 py-3 text-gray-500 font-medium">N° Reçu</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($tranches as $tranche)
                            <tr class="{{ $tranche['paiement'] ? 'bg-green-50' : 'bg-white' }} hover:bg-gray-50">
                                <td class="px-4 py-3 text-center">
                                    <span class="w-7 h-7 inline-flex items-center justify-center rounded-full text-xs font-bold
                                        {{ $tranche['paiement'] ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $tranche['numero'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">
                                    {{ number_format($tranche['montant_attendu'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    @if($tranche['paiement'])
                                        <span class="text-green-600">{{ number_format($tranche['paiement']->montant, 0, ',', ' ') }} FCFA</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-500">
                                    {{ $tranche['paiement'] ? $tranche['paiement']->date_paiement->format('d/m/Y') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs">
                                    @if($tranche['paiement'])
                                        <span class="px-2 py-0.5 bg-gray-100 rounded-full text-gray-600">
                                            {{ $tranche['paiement']->mode_paiement }}
                                        </span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($tranche['paiement'])
                                        <a href="{{ route('compta.recu', $tranche['paiement']) }}"
                                           class="font-mono text-xs text-blue-600 hover:underline">
                                            {{ $tranche['paiement']->reference }}
                                        </a>
                                    @else
                                        <span class="text-gray-300 text-xs">En attente</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($tranche['paiement'])
                                        <div class="flex gap-2 justify-end">
                                            <a href="{{ route('compta.recu', $tranche['paiement']) }}"
                                               class="text-xs text-blue-600 hover:text-blue-800">📥 PDF</a>
                                            <form method="POST" action="{{ route('compta.paiement.destroy', $tranche['paiement']) }}"
                                                  onsubmit="return confirm('Annuler ce paiement ?')">
                                                @csrf @method('DELETE')
                                                <button class="text-xs text-red-400 hover:text-red-600">Annuler</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Formulaire paiement --}}
            @if(!$contribution->est_solde)
                <div id="form-paiement" class="hidden bg-blue-50 border border-blue-200 rounded-xl p-5">
                    <h4 class="text-sm font-semibold text-blue-800 mb-4">💳 Enregistrer un paiement</h4>
                    <form method="POST" action="{{ route('compta.paiement.store', $contribution) }}"
                          class="grid grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Numéro de tranche <span class="text-red-500">*</span></label>
                            <select name="numero_tranche" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                                @foreach($tranches as $t)
                                    @if(! $t['paiement'])
                                        <option value="{{ $t['numero'] }}" {{ $t['numero'] == $contribution->getProchaineTranche() ? 'selected' : '' }}>
                                            Tranche {{ $t['numero'] }}
                                            ({{ number_format($t['montant_attendu'], 0, ',', ' ') }} FCFA attendus)
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Montant versé (FCFA) <span class="text-red-500">*</span></label>
                            <input type="number" name="montant"
                                value="{{ round((float)$contribution->montant_total / $contribution->nb_tranches) }}"
                                min="1" step="500" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Date de paiement <span class="text-red-500">*</span></label>
                            <input type="date" name="date_paiement" value="{{ date('Y-m-d') }}" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Mode de paiement <span class="text-red-500">*</span></label>
                            <select name="mode_paiement" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                                <option value="Espèces" selected>💵 Espèces</option>
                                <option value="Mobile Money">📱 Mobile Money</option>
                                <option value="Virement">🏦 Virement</option>
                                <option value="Chèque">📝 Chèque</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Observations</label>
                            <input type="text" name="observations" placeholder="Optionnel..."
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white">
                        </div>
                        <div class="col-span-2 flex gap-3">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                                ✅ Enregistrer le paiement
                            </button>
                            <button type="button"
                                onclick="document.getElementById('form-paiement').classList.add('hidden')"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('compta.index') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm transition">
            ← Retour
        </a>
    </div>

</div>
@endsection