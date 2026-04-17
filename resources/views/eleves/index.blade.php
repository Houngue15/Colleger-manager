{{-- resources/views/eleves/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Élèves')
@section('header', 'Gestion des élèves')

@section('content')
<div class="py-4">

    {{-- Barre d'actions --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <form method="GET" action="{{ route('eleves.index') }}" class="flex gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Rechercher par nom, prénom ou matricule..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <select name="sexe" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Tous</option>
                <option value="Masculin" {{ request('sexe') === 'Masculin' ? 'selected' : '' }}>Garçons</option>
                <option value="Féminin" {{ request('sexe') === 'Féminin' ? 'selected' : '' }}>Filles</option>
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                🔍 Filtrer
            </button>
            @if(request()->hasAny(['search', 'sexe']))
                <a href="{{ route('eleves.index') }}" class="text-sm text-gray-500 hover:text-red-500 px-3 py-2">✕ Reset</a>
            @endif
        </form>

        @permission('create')
        <a href="{{ route('eleves.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 whitespace-nowrap">
            ➕ Nouvel élève
        </a>
        @endpermission
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Matricule</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Nom complet</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Sexe</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Date de naissance</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe (année en cours)</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($eleves as $eleve)
                    @php $inscription = $eleve->inscriptionCourante(); @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 font-mono text-gray-500">{{ $eleve->matricule }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs flex-shrink-0">
                                    {{ strtoupper(substr($eleve->nom_eleve, 0, 1)) }}
                                </div>
                                <a href="{{ route('eleves.show', $eleve) }}"
                                   class="font-medium text-gray-800 hover:text-blue-600 transition">
                                    {{ $eleve->nom_complet }}
                                </a>
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="{{ $eleve->sexe === 'Masculin' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }} px-2 py-0.5 rounded-full text-xs font-medium">
                                {{ $eleve->sexe === 'Masculin' ? '👦' : '👧' }} {{ $eleve->sexe }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $eleve->date_naissance->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-gray-600">
                            @if($inscription)
                                <span class="font-medium">{{ $inscription->classe->nom_classe }}</span>
                                <span class="text-gray-400 text-xs ml-1">{{ $inscription->serie->nom_serie }}</span>
                            @else
                                <span class="text-gray-400 text-xs italic">Non inscrit</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2 justify-end">
                                <a href="{{ route('eleves.show', $eleve) }}"
                                   class="text-blue-600 hover:text-blue-800 text-xs font-medium">Voir</a>

                                @permission('edit')
                                <a href="{{ route('eleves.edit', $eleve) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">Modifier</a>
                                @endpermission

                                @permission('delete')
                                <form method="POST" action="{{ route('eleves.destroy', $eleve) }}"
                                      onsubmit="return confirm('Supprimer {{ $eleve->nom_complet }} ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                </form>
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">👨‍🎓</p>
                            <p>Aucun élève trouvé.</p>
                            @permission('create')
                            <a href="{{ route('eleves.create') }}" class="text-blue-600 hover:underline text-sm mt-1 inline-block">
                                Ajouter le premier élève
                            </a>
                            @endpermission
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($eleves->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $eleves->links() }}
            </div>
        @endif
    </div>

    <p class="text-xs text-gray-400 mt-3">{{ $eleves->total() }} élève(s) trouvé(s)</p>
</div>
@endsection
