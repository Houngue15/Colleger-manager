{{-- resources/views/notes/releve.blade.php --}}
@extends('layouts.app')

@section('title', 'Relevé de notes — ' . $eleve->nom_complet)
@section('header', 'Relevé de notes')

@section('content')
<div class="py-4 space-y-5">

    {{-- Entête élève --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-xl font-bold text-blue-700">
                {{ strtoupper(substr($eleve->nom_eleve, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $eleve->nom_complet }}</h2>
                <p class="text-sm text-gray-500 font-mono">{{ $eleve->matricule }}</p>
            </div>
        </div>

        @if($moyenne > 0)
            <div class="text-center">
                <p class="text-3xl font-bold {{ $moyenne >= 10 ? 'text-green-600' : 'text-red-500' }}">
                    {{ number_format($moyenne, 2) }}/20
                </p>
                <p class="text-xs text-gray-400 mt-0.5">Moyenne générale</p>
            </div>
        @endif
    </div>

    {{-- Notes par matière --}}
    @forelse($notes as $matiere => $notesMatiere)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">📚 {{ $matiere }}</h3>
                @php
                    $moyenneMatiere = $notesMatiere->avg('sur_20');
                @endphp
                <span class="text-sm font-bold {{ $moyenneMatiere >= 10 ? 'text-green-600' : 'text-red-500' }}">
                    Moy. {{ number_format($moyenneMatiere, 2) }}/20
                </span>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="text-left px-5 py-2 text-gray-400 font-medium">Type</th>
                        <th class="text-left px-5 py-2 text-gray-400 font-medium">Date</th>
                        <th class="text-left px-5 py-2 text-gray-400 font-medium">Trimestre</th>
                        <th class="text-center px-5 py-2 text-gray-400 font-medium">Note</th>
                        <th class="text-left px-5 py-2 text-gray-400 font-medium">Mention</th>
                        <th class="text-left px-5 py-2 text-gray-400 font-medium">Appréciation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($notesMatiere as $note)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-2 text-gray-600">{{ $note->evaluation->type }}</td>
                            <td class="px-5 py-2 text-gray-600">{{ $note->evaluation->date_evaluation->format('d/m/Y') }}</td>
                            <td class="px-5 py-2 text-gray-500 text-xs">{{ $note->evaluation->trimestre->nom ?? '—' }}</td>
                            <td class="px-5 py-2 text-center">
                                <span class="text-base font-bold {{ $note->sur_20 >= 10 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ number_format($note->sur_20, 2) }}
                                </span>
                                <span class="text-gray-400 text-xs">/20</span>
                            </td>
                            <td class="px-5 py-2">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $note->sur_20 >= 16 ? 'bg-green-100 text-green-700' :
                                       ($note->sur_20 >= 12 ? 'bg-blue-100 text-blue-700' :
                                       ($note->sur_20 >= 10 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                    {{ $note->mention }}
                                </span>
                            </td>
                            <td class="px-5 py-2 text-gray-400 text-xs italic">{{ $note->appreciation ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 text-center">
            <p class="text-4xl mb-2">📭</p>
            <p class="text-gray-400">Aucune note enregistrée pour cet élève.</p>
        </div>
    @endforelse

    <div class="flex gap-3">
        <a href="{{ route('eleves.show', $eleve) }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm transition">
            ← Retour à la fiche
        </a>
    </div>

</div>
@endsection