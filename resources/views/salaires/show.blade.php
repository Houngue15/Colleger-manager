{{-- resources/views/salaires/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Salaire — ' . $salaire->professeur->nom_complet)
@section('header', 'Fiche de salaire')

@section('content')
<div class="py-4 space-y-5">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Infos professeur --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-xl font-bold text-green-700 flex-shrink-0">
                    {{ strtoupper(substr($salaire->professeur->nom_prof, 0, 1)) }}
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-base">{{ $salaire->professeur->nom_complet }}</p>
                    <p class="text-xs text-gray-400">{{ $salaire->professeur->matiere?->nom_matiere ?? '—' }}</p>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Année scolaire</span>
                    <span class="font-medium">{{ $salaire->anneeScolaire->libelle }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Salaire brut / mois</span>
                    <span class="font-bold text-gray-800">{{ number_format($salaire->salaire_mensuel, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Indemnités / mois</span>
                    <span class="font-medium text-blue-600">+ {{ number_format($salaire->indemnites, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between border-t border-gray-100 pt-2">
                    <span class="text-gray-500 font-semibold">Total / mois</span>
                    <span class="font-bold text-green-700 text-base">{{ number_format($montantMensuelNet, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('salaires.edit', $salaire) }}"
                   class="text-xs text-amber-600 hover:text-amber-800 font-medium">✏️ Modifier</a>
            </div>
        </div>

        {{-- Résumé annuel --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">📊 Résumé annuel</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Mois payés</span>
                    <span class="font-bold text-blue-600">{{ $salaire->mois_payes }}/9</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total versé</span>
                    <span class="font-bold text-green-600">{{ number_format($salaire->total_verse, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Estimation annuelle</span>
                    <span class="text-gray-500">{{ number_format($montantMensuelNet * 9, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="h-2 rounded-full bg-green-500"
                         style="width:{{ $salaire->mois_payes > 0 ? round(($salaire->mois_payes/9)*100) : 0 }}%"></div>
                </div>
                <p class="text-xs text-gray-400 text-center mt-1">
                    {{ $salaire->mois_payes > 0 ? round(($salaire->mois_payes/9)*100) : 0 }}% de l'année couverte
                </p>
            </div>
        </div>
    </div>

    {{-- Tableau des mois --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">📅 Suivi mensuel</h3>
                <button onclick="document.getElementById('form-versement').classList.toggle('hidden')"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-lg text-xs font-medium transition">
                    ➕ Enregistrer un versement
                </button>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 text-gray-500 font-medium">Mois</th>
                        <th class="text-right px-4 py-3 text-gray-500 font-medium">Montant brut</th>
                        <th class="text-right px-4 py-3 text-gray-500 font-medium">Avance déduite</th>
                        <th class="text-right px-4 py-3 text-gray-500 font-medium">Retenue</th>
                        <th class="text-right px-4 py-3 text-gray-500 font-medium">Net versé</th>
                        <th class="text-center px-4 py-3 text-gray-500 font-medium">Date</th>
                        <th class="text-left px-4 py-3 text-gray-500 font-medium">Fiche</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($moisScolaires as $mois)
                        <tr class="{{ $mois['versement'] ? 'bg-green-50' : 'bg-white' }} hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $mois['libelle'] }}
                            </td>
                            @if($mois['versement'])
                                <td class="px-4 py-3 text-right text-gray-700">{{ number_format($mois['versement']->montant_verse, 0, ',', ' ') }}</td>
                                <td class="px-4 py-3 text-right text-orange-500">
                                    {{ $mois['versement']->avance > 0 ? '-'.number_format($mois['versement']->avance, 0, ',', ' ') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-right text-red-400">
                                    {{ $mois['versement']->retenue > 0 ? '-'.number_format($mois['versement']->retenue, 0, ',', ' ') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-green-600">
                                    {{ number_format($mois['versement']->net, 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-500">
                                    {{ $mois['versement']->date_versement->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('salaires.fiche-paie', $mois['versement']) }}"
                                       class="font-mono text-xs text-blue-600 hover:underline">
                                        {{ $mois['versement']->reference }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2 justify-end">
                                        <a href="{{ route('salaires.fiche-paie', $mois['versement']) }}"
                                           class="text-xs text-blue-600 hover:text-blue-800">📥 PDF</a>
                                        <form method="POST" action="{{ route('salaires.versement.destroy', $mois['versement']) }}"
                                              onsubmit="return confirm('Annuler ce versement ?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs text-red-400 hover:text-red-600">Annuler</button>
                                        </form>
                                    </div>
                                </td>
                            @else
                                <td colspan="6" class="px-4 py-3 text-center text-gray-400 text-xs italic">Non versé</td>
                                <td class="px-4 py-3"></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Formulaire versement --}}
        <div id="form-versement" class="hidden bg-green-50 border border-green-200 rounded-xl p-5">
            <h4 class="text-sm font-semibold text-green-800 mb-4">💵 Enregistrer un versement</h4>
            <form method="POST" action="{{ route('salaires.versement.store', $salaire) }}"
                  class="grid grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mois <span class="text-red-500">*</span></label>
                    <select name="mois" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                        @foreach($moisScolaires as $mois)
                            @if(! $mois['versement'])
                                <option value="{{ $mois['key'] }}">{{ $mois['libelle'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Montant brut versé (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" name="montant_verse"
                        value="{{ $montantMensuelNet }}"
                        min="1" step="500" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Avance à déduire (FCFA)</label>
                    <input type="number" name="avance" value="0" min="0" step="500"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Retenue (absence, etc.)</label>
                    <input type="number" name="retenue" value="0" min="0" step="500"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Date de versement <span class="text-red-500">*</span></label>
                    <input type="date" name="date_versement" value="{{ date('Y-m-d') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mode de paiement <span class="text-red-500">*</span></label>
                    <select name="mode_paiement" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                        <option value="Espèces">💵 Espèces</option>
                        <option value="Mobile Money">📱 Mobile Money</option>
                        <option value="Virement">🏦 Virement</option>
                        <option value="Chèque">📝 Chèque</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Observations</label>
                    <input type="text" name="observations" placeholder="Optionnel..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 bg-white">
                </div>
                <div class="col-span-2 flex gap-3">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                        ✅ Enregistrer le versement
                    </button>
                    <button type="button"
                        onclick="document.getElementById('form-versement').classList.add('hidden')"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <a href="{{ route('salaires.index') }}"
           class="inline-block text-sm text-gray-500 hover:text-blue-600">← Retour</a>
    </div>
</div>
</div>
@endsection