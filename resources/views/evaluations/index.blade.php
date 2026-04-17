{{-- resources/views/evaluations/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Évaluations')
@section('header', 'Gestion des évaluations')

@section('content')
<div class="py-4">

    <div class="flex flex-wrap gap-3 mb-5">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <select name="classe_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les classes</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->classe_id }}" {{ request('classe_id') == $classe->classe_id ? 'selected' : '' }}>
                        {{ $classe->nom_classe }}
                    </option>
                @endforeach
            </select>
            <select name="matiere_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les matières</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->matiere_id }}" {{ request('matiere_id') == $matiere->matiere_id ? 'selected' : '' }}>
                        {{ $matiere->nom_matiere }}
                    </option>
                @endforeach
            </select>
            <select name="trimestre_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Tous les trimestres</option>
                @foreach($trimestres as $trimestre)
                    <option value="{{ $trimestre->trimestre_id }}" {{ request('trimestre_id') == $trimestre->trimestre_id ? 'selected' : '' }}>
                        {{ $trimestre->nom }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                🔍 Filtrer
            </button>
        </form>

        @role('Admin,Manager,Censeur')
        <a href="{{ route('evaluations.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap">
            ➕ Nouvelle évaluation
        </a>
        @endrole
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Type</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Matière</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Trimestre</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Date</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Notes</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($evaluations as $evaluation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $evaluation->type === 'Composition' ? 'bg-purple-100 text-purple-700' :
                                   ($evaluation->type === 'Devoir' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ $evaluation->type }}
                            </span>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $evaluation->matiere->nom_matiere }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $evaluation->classe->nom_classe }} — {{ $evaluation->serie->nom_serie }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $evaluation->trimestre->nom ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $evaluation->date_evaluation->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-gray-600">
                            {{ $evaluation->nombre_notes }} / <span class="text-gray-400">∞</span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex gap-2 justify-end">
                                @role('Admin,Manager,Censeur')
                                <a href="{{ route('notes.saisie', $evaluation) }}"
                                   class="text-green-600 hover:text-green-800 text-xs font-medium">Saisir notes</a>
                                <a href="{{ route('evaluations.edit', $evaluation) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">Modifier</a>
                                <form method="POST" action="{{ route('evaluations.destroy', $evaluation) }}"
                                      onsubmit="return confirm('Supprimer cette évaluation ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                </form>
                                @endrole
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">📝</p>
                            <p>Aucune évaluation trouvée.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($evaluations->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $evaluations->links() }}</div>
        @endif
    </div>
</div>
@endsection