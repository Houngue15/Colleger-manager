{{-- resources/views/salaires/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Configurer un salaire')
@section('header', 'Configurer un salaire')

@section('content')
<div class="py-4 max-w-xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

        <div class="bg-green-50 border border-green-100 rounded-lg px-4 py-3 text-sm text-green-700">
            💡 Définissez le salaire mensuel brut du professeur pour l'année scolaire. Vous pourrez ensuite enregistrer chaque versement mensuel.
        </div>

        <form method="POST" action="{{ route('salaires.store') }}" class="space-y-5">
            @csrf

            {{-- Professeur --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Professeur <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" id="search_prof"
                        placeholder="Rechercher un professeur..."
                        autocomplete="off"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                </div>
                <div id="dropdown-prof" class="hidden mt-1 border border-gray-200 rounded-lg bg-white shadow-lg max-h-48 overflow-y-auto z-10 relative"></div>
                <div id="prof-sel" class="hidden mt-2 flex items-center gap-3 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                    <div class="w-8 h-8 bg-green-200 rounded-full flex items-center justify-center font-bold text-green-800 text-sm" id="prof-avatar"></div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-green-800" id="prof-nom"></p>
                        <p class="text-xs text-green-500" id="prof-matiere"></p>
                    </div>
                    <button type="button" onclick="clearProf()" class="text-green-400 hover:text-red-500 text-lg">✕</button>
                </div>
                <input type="hidden" name="professeur_id" id="professeur_id">
                @error('professeur_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Année --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Année scolaire <span class="text-red-500">*</span></label>
                <select name="annee_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @foreach($annees as $a)
                        <option value="{{ $a->annee_id }}" {{ $a->active ? 'selected' : '' }}>
                            {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Salaire et indemnités --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Salaire mensuel brut (FCFA) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="salaire_mensuel" value="{{ old('salaire_mensuel') }}"
                        min="1" step="500" placeholder="Ex: 150000" required
                        id="salaire_mensuel"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                        oninput="calculerTotal()">
                    @error('salaire_mensuel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Indemnités / mois (FCFA)</label>
                    <input type="number" name="indemnites" value="{{ old('indemnites', 0) }}"
                        min="0" step="500" placeholder="0"
                        id="indemnites"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                        oninput="calculerTotal()">
                </div>
            </div>

            {{-- Récapitulatif --}}
            <div id="recap" class="hidden bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Salaire mensuel</span>
                    <span class="font-semibold" id="recap-salaire">0 FCFA</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">+ Indemnités</span>
                    <span class="font-semibold text-blue-600" id="recap-indemnites">0 FCFA</span>
                </div>
                <div class="flex justify-between text-sm font-bold border-t border-green-200 pt-2">
                    <span>= Total / mois</span>
                    <span class="text-green-700 text-base" id="recap-total">0 FCFA</span>
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Estimation annuelle (9 mois)</span>
                    <span id="recap-annuel">0 FCFA</span>
                </div>
            </div>

            {{-- Observations --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea name="observations" rows="2" placeholder="Ex: Contrat à durée déterminée..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('observations') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    ✅ Enregistrer la grille
                </button>
                <a href="{{ route('salaires.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const professeurs = @json($professeurs->map(fn($p) => [
    'id'      => $p->professeur_id,
    'nom'     => $p->nom_prof . ' ' . $p->prenom_prof,
    'matiere' => $p->matiere?->nom_matiere ?? '—',
    'deja'    => in_array($p->professeur_id, $dejConfigs->toArray()),
]));

document.getElementById('search_prof').addEventListener('input', function() {
    const q  = this.value.toLowerCase().trim();
    const dd = document.getElementById('dropdown-prof');
    if (q.length < 2) { dd.classList.add('hidden'); return; }

    const res = professeurs.filter(p => p.nom.toLowerCase().includes(q)).slice(0, 8);
    dd.innerHTML = res.length === 0
        ? '<p class="px-4 py-3 text-sm text-gray-400">Aucun résultat.</p>'
        : res.map(p => `
            <div onclick="${p.deja ? '' : `selProf(${p.id},'${p.nom.replace(/'/g,"\\'")}','${p.matiere}')`}"
                class="flex items-center gap-3 px-4 py-3 border-b border-gray-50 last:border-0
                    ${p.deja ? 'opacity-50 cursor-not-allowed' : 'hover:bg-green-50 cursor-pointer'} transition">
                <div class="w-7 h-7 bg-green-100 rounded-full flex items-center justify-center font-bold text-green-700 text-xs">${p.nom.charAt(0)}</div>
                <div>
                    <p class="text-sm font-medium">${p.nom} ${p.deja ? '<span class="text-xs text-amber-500">(déjà configuré)</span>' : ''}</p>
                    <p class="text-xs text-gray-400">${p.matiere}</p>
                </div>
            </div>`).join('');
    dd.classList.remove('hidden');
});

function selProf(id, nom, matiere) {
    document.getElementById('professeur_id').value = id;
    document.getElementById('prof-nom').textContent     = nom;
    document.getElementById('prof-matiere').textContent = matiere;
    document.getElementById('prof-avatar').textContent  = nom.charAt(0).toUpperCase();
    document.getElementById('prof-sel').classList.remove('hidden');
    document.getElementById('dropdown-prof').classList.add('hidden');
    document.getElementById('search_prof').value = nom;
}
function clearProf() {
    document.getElementById('professeur_id').value = '';
    document.getElementById('prof-sel').classList.add('hidden');
    document.getElementById('search_prof').value = '';
}

document.addEventListener('click', e => {
    if (!e.target.closest('#search_prof') && !e.target.closest('#dropdown-prof'))
        document.getElementById('dropdown-prof').classList.add('hidden');
});

function calculerTotal() {
    const sal = parseFloat(document.getElementById('salaire_mensuel').value) || 0;
    const ind = parseFloat(document.getElementById('indemnites').value) || 0;
    if (sal <= 0) { document.getElementById('recap').classList.add('hidden'); return; }
    const total = sal + ind;
    document.getElementById('recap-salaire').textContent    = sal.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('recap-indemnites').textContent = ind.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('recap-total').textContent      = total.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('recap-annuel').textContent     = (total * 9).toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('recap').classList.remove('hidden');
}
</script>
@endsection