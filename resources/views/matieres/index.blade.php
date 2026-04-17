{{-- resources/views/matieres/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Matières')
@section('header', 'Gestion des matières')
@section('content')
<div class="py-4">
    <div class="flex justify-end mb-5">
        <a href="{{ route('matieres.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
            ➕ Nouvelle matière
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Matière</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Description</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Coefficient</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Professeurs</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($matieres as $matiere)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $matiere->nom_matiere }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $matiere->description_matiere ?: '—' }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                                {{ $matiere->coefficient }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $matiere->professeurs_count ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex gap-3 justify-end">
                                <a href="{{ route('matieres.edit', $matiere) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">Modifier</a>
                                <form method="POST" action="{{ route('matieres.destroy', $matiere) }}"
                                      onsubmit="return confirm('Supprimer {{ $matiere->nom_matiere }} ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Aucune matière.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection