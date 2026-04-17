{{-- resources/views/paiements/create-contribution.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouvelle contribution')
@section('header', 'Créer une contribution')

@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

        <form method="POST" action="{{ route('compta.store') }}" class="space-y-5">
            @csrf

            {{-- Type de contribution --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Type de contribution <span class="text-red-500">*</span>
                </label>
                <select name="type_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('type_id') border-red-400 @enderror">
                    <option value="">— Sélectionner —</option>
                    @foreach($types as $t)
                        <option value="{{ $t->type_id }}" {{ old('type_id') == $t->type_id ? 'selected' : '' }}>
                            {{ $t->libelle }} ({{ $t->concerne }})
                        </option>
                    @endforeach
                </select>
                @error('type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <a href="{{ route('compta.types') }}" class="text-xs text-blue-500 hover:underline mt-1 inline-block">
                    + Créer un nouveau type
                </a>
            </div>

            {{-- Année scolaire --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Année scolaire <span class="text-red-500">*</span>
                </label>
                <select name="annee_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @foreach($annees as $a)
                        <option value="{{ $a->annee_id }}" {{ $a->active ? 'selected' : '' }}>
                            {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Qui paye ? --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Qui doit payer ? <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-3 mb-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="concerne" value="eleve" checked
                            class="text-blue-600" onchange="switchConcerne('eleve')">
                        <span class="text-sm font-medium text-gray-700">👨‍🎓 Élève</span>
                    </label>
                </div>

                {{-- Recherche élève --}}
                <div id="bloc-eleve">
                    <div class="relative">
                        <input type="text" id="search_eleve"
                            placeholder="Rechercher par nom ou matricule..."
                            autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                    </div>
                    <div id="dropdown-eleve" class="hidden mt-1 border border-gray-200 rounded-lg bg-white shadow-lg max-h-48 overflow-y-auto z-10 relative"></div>
                    <div id="eleve-sel" class="hidden mt-2 flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                        <div class="w-8 h-8 bg-blue-200 rounded-full flex items-center justify-center font-bold text-blue-800 text-sm" id="eleve-avatar"></div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-blue-800" id="eleve-nom"></p>
                            <p class="text-xs text-blue-500 font-mono" id="eleve-mat"></p>
                        </div>
                        <button type="button" onclick="clearEleve()" class="text-blue-400 hover:text-red-500 text-lg">✕</button>
                    </div>
                </div>


                <input type="hidden" name="personne_id" id="personne_id">
                @error('personne_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Montant et tranches --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Montant total (FCFA) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="montant_total" value="{{ old('montant_total') }}"
                        min="1" step="500" placeholder="Ex: 75000" required
                        id="montant_total"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                        oninput="calculerTranches()">
                    @error('montant_total') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nombre de tranches <span class="text-red-500">*</span>
                    </label>
                    <select name="nb_tranches" id="nb_tranches" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                        onchange="calculerTranches()">
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('nb_tranches', 3) == $i ? 'selected' : '' }}>
                                {{ $i }} tranche{{ $i > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- Aperçu des tranches --}}
            <div id="apercu-tranches" class="bg-gray-50 border border-gray-200 rounded-lg p-4 hidden">
                <p class="text-xs font-semibold text-gray-500 mb-2">📅 Aperçu des tranches</p>
                <div id="liste-tranches" class="space-y-1"></div>
            </div>

            {{-- Observations --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea name="observations" rows="2" placeholder="Notes éventuelles..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('observations') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    ✅ Créer la contribution
                </button>
                <a href="{{ route('compta.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const eleves      = @json($eleves->map(fn($e) => ['id' => $e->eleve_id, 'nom' => $e->nom_complet, 'matricule' => $e->matricule]));
const professeurs = @json($professeurs->map(fn($p) => ['id' => $p->professeur_id, 'nom' => $p->nom_complet ?? ($p->nom_prof . ' ' . $p->prenom_prof)]));

function switchConcerne(mode) {
    document.getElementById('bloc-eleve').classList.toggle('hidden', mode !== 'eleve');
    document.getElementById('bloc-prof').classList.toggle('hidden', mode !== 'professeur');
    document.getElementById('personne_id').value = '';
}

// ── Recherche élève ────────────────────────────────────────────────────────────
document.getElementById('search_eleve').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    const dd = document.getElementById('dropdown-eleve');
    if (q.length < 2) { dd.classList.add('hidden'); return; }
    const res = eleves.filter(e => e.nom.toLowerCase().includes(q) || e.matricule.toLowerCase().includes(q)).slice(0,8);
    dd.innerHTML = res.length === 0
        ? '<p class="px-4 py-3 text-sm text-gray-400">Aucun résultat.</p>'
        : res.map(e => `<div onclick="selEleve(${e.id},'${e.nom.replace(/'/g,"\\'")}','${e.matricule}')"
            class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition">
            <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs">${e.nom.charAt(0)}</div>
            <div><p class="text-sm font-medium">${e.nom}</p><p class="text-xs text-gray-400 font-mono">${e.matricule}</p></div>
        </div>`).join('');
    dd.classList.remove('hidden');
});

function selEleve(id, nom, mat) {
    document.getElementById('personne_id').value = id;
    document.getElementById('eleve-nom').textContent = nom;
    document.getElementById('eleve-mat').textContent = mat;
    document.getElementById('eleve-avatar').textContent = nom.charAt(0).toUpperCase();
    document.getElementById('eleve-sel').classList.remove('hidden');
    document.getElementById('dropdown-eleve').classList.add('hidden');
    document.getElementById('search_eleve').value = nom;
}
function clearEleve() {
    document.getElementById('personne_id').value = '';
    document.getElementById('eleve-sel').classList.add('hidden');
    document.getElementById('search_eleve').value = '';
}

// ── Recherche professeur ───────────────────────────────────────────────────────
document.getElementById('search_prof').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    const dd = document.getElementById('dropdown-prof');
    if (q.length < 2) { dd.classList.add('hidden'); return; }
    const res = professeurs.filter(p => p.nom.toLowerCase().includes(q)).slice(0,8);
    dd.innerHTML = res.length === 0
        ? '<p class="px-4 py-3 text-sm text-gray-400">Aucun résultat.</p>'
        : res.map(p => `<div onclick="selProf(${p.id},'${p.nom.replace(/'/g,"\\'")}' )"
            class="flex items-center gap-3 px-4 py-3 hover:bg-green-50 cursor-pointer border-b border-gray-50 last:border-0 transition">
            <div class="w-7 h-7 bg-green-100 rounded-full flex items-center justify-center font-bold text-green-700 text-xs">${p.nom.charAt(0)}</div>
            <p class="text-sm font-medium">${p.nom}</p>
        </div>`).join('');
    dd.classList.remove('hidden');
});

function selProf(id, nom) {
    document.getElementById('personne_id').value = id;
    document.getElementById('prof-nom').textContent = nom;
    document.getElementById('prof-avatar').textContent = nom.charAt(0).toUpperCase();
    document.getElementById('prof-sel').classList.remove('hidden');
    document.getElementById('dropdown-prof').classList.add('hidden');
    document.getElementById('search_prof').value = nom;
}
function clearProf() {
    document.getElementById('personne_id').value = '';
    document.getElementById('prof-sel').classList.add('hidden');
    document.getElementById('search_prof').value = '';
}

// Fermer dropdowns
document.addEventListener('click', e => {
    if (!e.target.closest('#search_eleve') && !e.target.closest('#dropdown-eleve')) document.getElementById('dropdown-eleve').classList.add('hidden');
    if (!e.target.closest('#search_prof')  && !e.target.closest('#dropdown-prof'))  document.getElementById('dropdown-prof').classList.add('hidden');
});

// ── Aperçu tranches ────────────────────────────────────────────────────────────
function calculerTranches() {
    const montant  = parseFloat(document.getElementById('montant_total').value) || 0;
    const nb       = parseInt(document.getElementById('nb_tranches').value) || 1;
    const apercu   = document.getElementById('apercu-tranches');
    const liste    = document.getElementById('liste-tranches');
    if (montant <= 0) { apercu.classList.add('hidden'); return; }
    const parTranche = Math.round(montant / nb);
    liste.innerHTML  = Array.from({length: nb}, (_, i) =>
        `<div class="flex justify-between text-xs text-gray-600 py-0.5">
            <span>Tranche ${i+1}</span>
            <span class="font-semibold">${parTranche.toLocaleString('fr-FR')} FCFA</span>
        </div>`
    ).join('');
    apercu.classList.remove('hidden');
}
calculerTranches();
</script>
@endsection