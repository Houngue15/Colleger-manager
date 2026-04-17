{{-- resources/views/inscriptions/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouvelle inscription')
@section('header', 'Inscrire des élèves')

@section('content')
<div class="py-4 space-y-5">

    {{-- Onglets --}}
    <div class="flex gap-1 bg-gray-100 p-1 rounded-xl w-fit">
        <button onclick="switchMode('individuel')" id="btn-individuel"
            class="px-5 py-2 rounded-lg text-sm font-medium transition mode-btn active-tab">
            👤 Individuel
        </button>
        <button onclick="switchMode('masse')" id="btn-masse"
            class="px-5 py-2 rounded-lg text-sm font-medium transition mode-btn inactive-tab">
            👥 En masse
        </button>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- MODE INDIVIDUEL                                                        --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div id="panel-individuel" class="max-w-2xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Recherche live --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Rechercher un élève <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" id="search_individuel"
                        placeholder="Tapez le nom, prénom ou matricule..."
                        autocomplete="off"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                </div>

                {{-- Dropdown résultats --}}
                <div id="dropdown-individuel"
                     class="hidden mt-1 border border-gray-200 rounded-lg bg-white shadow-lg max-h-52 overflow-y-auto z-10 relative">
                </div>

                {{-- Élève sélectionné --}}
                <div id="eleve-selectionne" class="hidden mt-2 flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
                    <div class="w-9 h-9 bg-blue-200 rounded-full flex items-center justify-center font-bold text-blue-800 text-sm flex-shrink-0" id="avatar-sel"></div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-blue-800" id="nom-sel"></p>
                        <p class="text-xs text-blue-500 font-mono" id="mat-sel"></p>
                    </div>
                    <button type="button" onclick="deselectionnerEleve()" class="text-blue-400 hover:text-red-500 text-lg leading-none">✕</button>
                </div>

                <input type="hidden" name="eleve_id" id="eleve_id_hidden" form="form-individuel">
                @error('eleve_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <form id="form-individuel" method="POST" action="{{ route('inscriptions.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="eleve_id" id="eleve_id_form">

                {{-- Année --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Année scolaire <span class="text-red-500">*</span></label>
                    <select name="annee_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($annees as $annee)
                            <option value="{{ $annee->annee_id }}" {{ $annee->active ? 'selected' : '' }}>
                                {{ $annee->libelle }} {{ $annee->active ? '✅' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Classe et Série --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Classe <span class="text-red-500">*</span></label>
                        <select name="classe_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">— Choisir —</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->classe_id }}" {{ old('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                                    {{ $classe->nom_classe }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Série <span class="text-red-500">*</span></label>
                        <select name="serie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">— Choisir —</option>
                            @foreach($series as $serie)
                                <option value="{{ $serie->serie_id }}" {{ old('serie_id') == $serie->serie_id ? 'selected' : '' }}>
                                    {{ $serie->nom_serie }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Statut et Frais --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select name="statut" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="Inscrit" selected>✅ Inscrit</option>
                            <option value="Transféré">🔄 Transféré</option>
                            <option value="Abandonné">❌ Abandonné</option>
                            <option value="Diplômé">🎓 Diplômé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Frais d'inscription (FCFA)</label>
                        <input type="number" name="frais_inscription" min="0" step="500" placeholder="Ex: 25000"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                        ✅ Inscrire l'élève
                    </button>
                    <a href="{{ route('inscriptions.index') }}"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- MODE EN MASSE                                                          --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div id="panel-masse" class="hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">

            {{-- Paramètres communs --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pb-4 border-b border-gray-100">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Année scolaire <span class="text-red-500">*</span></label>
                    <select id="masse_annee" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($annees as $annee)
                            <option value="{{ $annee->annee_id }}" {{ $annee->active ? 'selected' : '' }}>
                                {{ $annee->libelle }} {{ $annee->active ? '✅' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Classe <span class="text-red-500">*</span></label>
                    <select id="masse_classe" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->classe_id }}">{{ $classe->nom_classe }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Série <span class="text-red-500">*</span></label>
                    <select id="masse_serie" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">— Choisir —</option>
                        @foreach($series as $serie)
                            <option value="{{ $serie->serie_id }}">{{ $serie->nom_serie }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Frais (FCFA)</label>
                    <input type="number" id="masse_frais" min="0" step="500" placeholder="Ex: 25000"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            {{-- Recherche + filtres --}}
            <div class="flex flex-wrap gap-2 items-center">
                <div class="relative flex-1 min-w-48">
                    <input type="text" id="search_masse"
                        placeholder="Filtrer par nom, prénom ou matricule..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                </div>
                <button onclick="toutSelectionner()" class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-4 py-2 rounded-lg text-xs font-medium transition">
                    ☑️ Tout sélectionner
                </button>
                <button onclick="toutDeselectionner()" class="bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200 px-4 py-2 rounded-lg text-xs font-medium transition">
                    ⬜ Tout désélectionner
                </button>
                <span id="compteur-sel" class="text-sm text-blue-600 font-semibold ml-1">0 sélectionné(s)</span>
            </div>

            {{-- Liste des élèves --}}
            <div id="liste-masse" class="border border-gray-100 rounded-xl overflow-hidden max-h-96 overflow-y-auto">
                @forelse($eleves as $eleve)
                    <label class="eleve-row flex items-center gap-3 px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition"
                           data-nom="{{ strtolower($eleve->nom_complet) }}"
                           data-mat="{{ strtolower($eleve->matricule) }}">
                        <input type="checkbox" name="eleves_ids[]" value="{{ $eleve->eleve_id }}"
                            form="form-masse"
                            class="checkbox-eleve w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                            onchange="majCompteur()">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs flex-shrink-0">
                            {{ strtoupper(substr($eleve->nom_eleve, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">{{ $eleve->nom_complet }}</p>
                            <p class="text-xs text-gray-400 font-mono">{{ $eleve->matricule }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $eleve->sexe === 'Masculin' ? '👦' : '👧' }}</span>
                    </label>
                @empty
                    <p class="px-5 py-6 text-center text-gray-400 text-sm">Tous les élèves sont déjà inscrits.</p>
                @endforelse
            </div>

            {{-- Formulaire caché pour soumission en masse --}}
            <form id="form-masse" method="POST" action="{{ route('inscriptions.storeMasse') }}">
                @csrf
                <input type="hidden" name="annee_id"          id="masse_annee_hidden">
                <input type="hidden" name="classe_id"         id="masse_classe_hidden">
                <input type="hidden" name="serie_id"          id="masse_serie_hidden">
                <input type="hidden" name="frais_inscription" id="masse_frais_hidden">
            </form>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="soumettreEnMasse()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    ✅ Inscrire les élèves sélectionnés
                </button>
                <a href="{{ route('inscriptions.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </div>
    </div>

</div>

<style>
.active-tab   { background: white; color: #1d4ed8; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
.inactive-tab { color: #6b7280; }
</style>

<script>
// ── Onglets ──────────────────────────────────────────────────────────────────
function switchMode(mode) {
    document.getElementById('panel-individuel').classList.toggle('hidden', mode !== 'individuel');
    document.getElementById('panel-masse').classList.toggle('hidden', mode !== 'masse');
    document.getElementById('btn-individuel').className = 'px-5 py-2 rounded-lg text-sm font-medium transition mode-btn ' + (mode === 'individuel' ? 'active-tab' : 'inactive-tab');
    document.getElementById('btn-masse').className      = 'px-5 py-2 rounded-lg text-sm font-medium transition mode-btn ' + (mode === 'masse'       ? 'active-tab' : 'inactive-tab');
}

// ── Recherche individuelle ────────────────────────────────────────────────────
const eleves = @json($eleves->map(fn($e) => ['id' => $e->eleve_id, 'nom' => $e->nom_complet, 'matricule' => $e->matricule]));

document.getElementById('search_individuel').addEventListener('input', function () {
    const q          = this.value.toLowerCase().trim();
    const dropdown   = document.getElementById('dropdown-individuel');

    if (q.length < 2) { dropdown.classList.add('hidden'); dropdown.innerHTML = ''; return; }

    const resultats = eleves.filter(e =>
        e.nom.toLowerCase().includes(q) || e.matricule.toLowerCase().includes(q)
    ).slice(0, 8);

    if (resultats.length === 0) {
        dropdown.innerHTML = '<p class="px-4 py-3 text-sm text-gray-400">Aucun élève trouvé.</p>';
        dropdown.classList.remove('hidden');
        return;
    }

    dropdown.innerHTML = resultats.map(e => `
        <div onclick="selectionnerEleve(${e.id}, '${e.nom.replace(/'/g, "\\'")}', '${e.matricule}')"
             class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-50 last:border-0 transition">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs flex-shrink-0">
                ${e.nom.charAt(0).toUpperCase()}
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">${e.nom}</p>
                <p class="text-xs text-gray-400 font-mono">${e.matricule}</p>
            </div>
        </div>`).join('');

    dropdown.classList.remove('hidden');
});

function selectionnerEleve(id, nom, matricule) {
    document.getElementById('eleve_id_form').value = id;
    document.getElementById('nom-sel').textContent  = nom;
    document.getElementById('mat-sel').textContent  = matricule;
    document.getElementById('avatar-sel').textContent = nom.charAt(0).toUpperCase();
    document.getElementById('eleve-selectionne').classList.remove('hidden');
    document.getElementById('dropdown-individuel').classList.add('hidden');
    document.getElementById('search_individuel').value = nom;
}

function deselectionnerEleve() {
    document.getElementById('eleve_id_form').value = '';
    document.getElementById('eleve-selectionne').classList.add('hidden');
    document.getElementById('search_individuel').value = '';
}

// Fermer dropdown si clic ailleurs
document.addEventListener('click', e => {
    if (! e.target.closest('#search_individuel') && ! e.target.closest('#dropdown-individuel')) {
        document.getElementById('dropdown-individuel').classList.add('hidden');
    }
});

// ── Recherche en masse ────────────────────────────────────────────────────────
document.getElementById('search_masse').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.eleve-row').forEach(row => {
        const visible = row.dataset.nom.includes(q) || row.dataset.mat.includes(q);
        row.style.display = visible ? '' : 'none';
    });
});

function toutSelectionner() {
    document.querySelectorAll('.checkbox-eleve:not([style*="display: none"])').forEach(cb => {
        const row = cb.closest('.eleve-row');
        if (row.style.display !== 'none') cb.checked = true;
    });
    majCompteur();
}

function toutDeselectionner() {
    document.querySelectorAll('.checkbox-eleve').forEach(cb => cb.checked = false);
    majCompteur();
}

function majCompteur() {
    const n = document.querySelectorAll('.checkbox-eleve:checked').length;
    document.getElementById('compteur-sel').textContent = n + ' sélectionné(s)';
}

function soumettreEnMasse() {
    const selectionnes = document.querySelectorAll('.checkbox-eleve:checked');
    if (selectionnes.length === 0) {
        alert('Veuillez sélectionner au moins un élève.');
        return;
    }

    const annee  = document.getElementById('masse_annee').value;
    const classe = document.getElementById('masse_classe').value;
    const serie  = document.getElementById('masse_serie').value;

    if (! annee || ! classe || ! serie) {
        alert('Veuillez renseigner l\'année scolaire, la classe et la série.');
        return;
    }

    document.getElementById('masse_annee_hidden').value  = annee;
    document.getElementById('masse_classe_hidden').value = classe;
    document.getElementById('masse_serie_hidden').value  = serie;
    document.getElementById('masse_frais_hidden').value  = document.getElementById('masse_frais').value;

    if (confirm(`Inscrire ${selectionnes.length} élève(s) ?`)) {
        document.getElementById('form-masse').submit();
    }
}
</script>
@endsection