{{-- resources/views/inscriptions/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Inscriptions')
@section('header', 'Gestion des inscriptions')

@section('content')
<div class="py-4">

    {{-- Filtres --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Rechercher un élève..."
                class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-48">

            <select name="classe_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les classes</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->classe_id }}" {{ request('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                        {{ $classe->nom_classe }}
                    </option>
                @endforeach
            </select>

            <select name="serie_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les séries</option>
                @foreach($series as $serie)
                    <option value="{{ $serie->serie_id }}" {{ request('serie_id') == $serie->serie_id ? 'selected' : '' }}>
                        {{ $serie->nom_serie }}
                    </option>
                @endforeach
            </select>

            <select name="annee_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les années</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee->annee_id }}" {{ request('annee_id') == $annee->annee_id ? 'selected' : '' }}>
                        {{ $annee->libelle }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                🔍 Filtrer
            </button>
            @if(request()->hasAny(['search', 'classe_id', 'serie_id', 'annee_id']))
                <a href="{{ route('inscriptions.index') }}" class="text-sm text-gray-500 hover:text-red-500 px-3 py-2">✕ Reset</a>
            @endif
        </form>

        <a href="{{ route('inscriptions.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 whitespace-nowrap">
            ➕ Nouvelle inscription
        </a>
    </div>

    {{-- Année active badge --}}
    @if($anneeActive)
        <div class="flex items-center gap-2 mb-4 text-sm text-gray-500">
            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full font-medium text-xs">
                📅 Année active : {{ $anneeActive->libelle }}
            </span>
            <span class="text-gray-400">— Affichage par défaut sur l'année en cours</span>
        </div>
    @endif

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Élève</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Série</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Année scolaire</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Statut</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Date</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($inscriptions as $inscription)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs flex-shrink-0">
                                    {{ strtoupper(substr($inscription->eleve->nom_eleve, 0, 1)) }}
                                </div>
                                <div>
                                    <a href="{{ route('eleves.show', $inscription->eleve) }}"
                                       class="font-medium text-gray-800 hover:text-blue-600 transition">
                                        {{ $inscription->eleve->nom_complet }}
                                    </a>
                                    <p class="text-xs text-gray-400 font-mono">{{ $inscription->eleve->matricule }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-700">{{ $inscription->classe->nom_classe }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $inscription->serie->nom_serie }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $inscription->anneeScolaire->libelle }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statutColors = [
                                    'Inscrit'   => 'bg-green-100 text-green-700',
                                    'Transféré' => 'bg-blue-100 text-blue-700',
                                    'Abandonné' => 'bg-red-100 text-red-700',
                                    'Diplômé'   => 'bg-purple-100 text-purple-700',
                                ];
                                $cls = $statutColors[$inscription->statut] ?? 'bg-gray-100 text-gray-600';
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">
                                {{ $inscription->statut }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400 text-xs">
                            {{ $inscription->created_at?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3 justify-end">
                                <a href="{{ route('inscriptions.show', $inscription) }}"
                                   class="text-blue-600 hover:text-blue-800 text-xs font-medium">Voir</a>
                                <a href="{{ route('inscriptions.edit', $inscription) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">Modifier</a>
                                <form method="POST" action="{{ route('inscriptions.destroy', $inscription) }}"
                                      onsubmit="return confirm('Supprimer cette inscription ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">📋</p>
                            <p>Aucune inscription trouvée.</p>
                            <a href="{{ route('inscriptions.create') }}"
                               class="text-blue-600 hover:underline text-sm mt-1 inline-block">
                                Créer la première inscription
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($inscriptions->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $inscriptions->links() }}
            </div>
        @endif
    </div>

    <p class="text-xs text-gray-400 mt-3">{{ $inscriptions->total() }} inscription(s) trouvée(s)</p>

</div>
@endsection