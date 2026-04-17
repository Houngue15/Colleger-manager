{{-- resources/views/bulletins/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Bulletins')
@section('header', 'Génération des bulletins')

@section('content')
<div class="py-4 space-y-5">

    @if(! $anneeActive)
        <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-lg">
            ⚠️ Aucune année scolaire active. <a href="{{ route('annees-scolaires.index') }}" class="underline font-medium">Activez-en une</a> pour générer des bulletins.
        </div>
    @else

    {{-- Génération par classe --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-4">🏫 Bulletins par classe (ZIP)</h3>
        <form method="GET" action="#" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Classe</label>
                <select name="classe_id" id="classe_zip"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-40">
                    <option value="">— Choisir —</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->classe_id }}">{{ $classe->nom_classe }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trimestre</label>
                <select name="trimestre_id" id="trimestre_zip"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-44">
                    <option value="">— Choisir —</option>
                    @foreach($trimestres as $trimestre)
                        <option value="{{ $trimestre->trimestre_id }}">{{ $trimestre->nom }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="telechargerClasse()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
                📥 Télécharger ZIP
            </button>
        </form>
    </div>

    {{-- Bulletin individuel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-4">👨‍🎓 Bulletin individuel</h3>
        <form method="GET" action="#" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Matricule ou nom de l'élève</label>
                <input type="text" id="search_eleve" placeholder="Rechercher..."
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-56">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trimestre</label>
                <select id="trimestre_indiv"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-44">
                    <option value="">— Choisir —</option>
                    @foreach($trimestres as $trimestre)
                        <option value="{{ $trimestre->trimestre_id }}">{{ $trimestre->nom }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="rechercherEleve()"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                🔍 Rechercher
            </button>
        </form>

        {{-- Résultats de recherche --}}
        <div id="resultats_eleves" class="mt-4 hidden">
            <div id="liste_eleves" class="divide-y divide-gray-50 border border-gray-100 rounded-lg overflow-hidden"></div>
        </div>
    </div>

    {{-- Lien rapide depuis la fiche élève --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-700">
        💡 <strong>Astuce :</strong> Vous pouvez aussi générer le bulletin directement depuis la
        <a href="{{ route('eleves.index') }}" class="underline font-medium">fiche d'un élève</a>.
    </div>

    @endif
</div>

<script>
function telechargerClasse() {
    const classeId    = document.getElementById('classe_zip').value;
    const trimestreId = document.getElementById('trimestre_zip').value;
    if (!classeId || !trimestreId) {
        alert('Veuillez sélectionner une classe et un trimestre.');
        return;
    }
    window.location.href = `/bulletins/classe/${classeId}/trimestre/${trimestreId}`;
}

function rechercherEleve() {
    const q           = document.getElementById('search_eleve').value;
    const trimestreId = document.getElementById('trimestre_indiv').value;
    if (!q) { alert('Entrez un nom ou matricule.'); return; }

    fetch(`/api/eleves/search?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(eleves => {
            const container = document.getElementById('liste_eleves');
            const wrapper   = document.getElementById('resultats_eleves');
            wrapper.classList.remove('hidden');
            container.innerHTML = '';

            if (eleves.length === 0) {
                container.innerHTML = '<p class="px-4 py-3 text-gray-400 text-sm">Aucun élève trouvé.</p>';
                return;
            }

            eleves.forEach(eleve => {
                container.innerHTML += `
                    <div class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                        <div>
                            <p class="text-sm font-medium text-gray-800">${eleve.nom_complet}</p>
                            <p class="text-xs text-gray-400 font-mono">${eleve.matricule}</p>
                        </div>
                        <div class="flex gap-2">
                            ${trimestreId ? `
                            <a href="/bulletins/apercu/${eleve.eleve_id}/trimestre/${trimestreId}"
                               target="_blank"
                               class="text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                                👁️ Aperçu
                            </a>
                            <a href="/bulletins/telecharger/${eleve.eleve_id}/trimestre/${trimestreId}"
                               class="text-xs bg-green-600 text-white hover:bg-green-700 px-3 py-1.5 rounded-lg transition">
                                📥 PDF
                            </a>` : '<span class="text-xs text-amber-600">Choisissez un trimestre</span>'}
                        </div>
                    </div>`;
            });
        });
}
</script>
@endsection