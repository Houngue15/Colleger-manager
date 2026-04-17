{{-- resources/views/notes/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Notes')
@section('header', 'Gestion des notes')
@section('content')
<div class="py-4">
    <p class="text-sm text-gray-500 mb-5">
        Sélectionnez une évaluation pour saisir ou consulter les notes.
    </p>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Type</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Matière</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Classe</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Date</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Notes saisies</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Moy. classe</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($evaluations as $evaluation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                {{ $evaluation->type }}
                            </span>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $evaluation->matiere->nom_matiere }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $evaluation->classe->nom_classe }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $evaluation->date_evaluation->format('d/m/Y') }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $evaluation->nombre_notes }}</td>
                        <td class="px-5 py-3">
                            @if($evaluation->nombre_notes > 0)
                                <span class="{{ $evaluation->moyenne_classe >= 10 ? 'text-green-600' : 'text-red-500' }} font-semibold">
                                    {{ number_format($evaluation->moyenne_classe, 2) }}/20
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            @role('Admin,Manager,Censeur')
                            <a href="{{ route('notes.saisie', $evaluation) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                ✏️ Saisir / Modifier
                            </a>
                            @endrole
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">📭</p>
                            <p>Aucune évaluation disponible.</p>
                            <a href="{{ route('evaluations.create') }}" class="text-blue-600 hover:underline text-sm mt-1 inline-block">
                                Créer une évaluation
                            </a>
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