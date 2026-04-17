{{-- resources/views/emplois-temps/index.blade.php --}}
@extends('layouts.app')

@section('title', "Emploi du temps")
@section('header', "Emploi du temps")

@section('content')
<div class="py-4">

    {{-- Filtres --}}
    <div class="flex flex-wrap gap-3 mb-5">
        <form method="GET" class="flex gap-2 flex-wrap">
            <select name="classe_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les classes</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->classe_id }}" {{ $classeId == $classe->classe_id ? 'selected' : '' }}>
                        {{ $classe->nom_classe }}
                    </option>
                @endforeach
            </select>
            <select name="serie_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les séries</option>
                @foreach($series as $serie)
                    <option value="{{ $serie->serie_id }}" {{ $serieId == $serie->serie_id ? 'selected' : '' }}>
                        {{ $serie->nom_serie }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                🔍 Afficher
            </button>
        </form>

        @role('Admin,Censeur')
        <a href="{{ route('emplois-temps.create') }}"
           class="ml-auto bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
            ➕ Ajouter un créneau
        </a>
        @endrole
    </div>

    {{-- Grille horaire --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm min-w-[700px]">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium w-24">Jour</th>
                    @foreach($emplois->flatten()->pluck('heure_debut')->unique()->sort()->values() as $heure)
                        <th class="text-center px-3 py-3 text-gray-500 font-medium text-xs">{{ $heure }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($jours as $jour)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-700">{{ $jour }}</td>
                        @php $coursJour = $emplois->get($jour, collect()); @endphp
                        @if($coursJour->isEmpty())
                            <td colspan="10" class="px-4 py-3 text-gray-300 text-xs italic">Aucun cours</td>
                        @else
                            <td colspan="10" class="px-4 py-2">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($coursJour as $cours)
                                        <div class="bg-blue-50 border border-blue-100 rounded-lg px-3 py-2 min-w-[140px]">
                                            <p class="text-xs font-semibold text-blue-800">{{ $cours->matiere->nom_matiere }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $cours->heure_debut }} – {{ $cours->heure_fin }}</p>
                                            <p class="text-xs text-gray-600">{{ $cours->professeur->nom_complet }}</p>
                                            @if($cours->salle)
                                                <p class="text-xs text-gray-400">🏫 {{ $cours->salle }}</p>
                                            @endif
                                            @role('Admin,Censeur')
                                            <div class="flex gap-2 mt-1.5">
                                                <a href="{{ route('emplois-temps.edit', $cours) }}"
                                                   class="text-xs text-amber-600 hover:underline">Modifier</a>
                                                <form method="POST" action="{{ route('emplois-temps.destroy', $cours) }}"
                                                      onsubmit="return confirm('Supprimer ce créneau ?')">
                                                    @csrf @method('DELETE')
                                                    <button class="text-xs text-red-500 hover:underline">Supprimer</button>
                                                </form>
                                            </div>
                                            @endrole
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection