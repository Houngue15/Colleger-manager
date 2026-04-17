{{-- resources/views/professeurs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Professeurs')
@section('header', 'Gestion des professeurs')

@section('content')
<div class="py-4">

    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <form method="GET" class="flex gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Rechercher par nom ou email..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <select name="matiere_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Toutes les matières</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->matiere_id }}" {{ request('matiere_id') == $matiere->matiere_id ? 'selected' : '' }}>
                        {{ $matiere->nom_matiere }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">
                🔍 Filtrer
            </button>
        </form>

        @role('Admin,Censeur')
        <a href="{{ route('professeurs.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap">
            ➕ Nouveau professeur
        </a>
        @endrole
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($professeurs as $prof)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                <div class="flex items-start gap-3">
                    <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center text-lg font-bold text-green-700 flex-shrink-0">
                        {{ strtoupper(substr($prof->nom_prof, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800">{{ $prof->nom_complet }}</p>
                        <p class="text-xs text-blue-600 font-medium mt-0.5">{{ $prof->matiere->nom_matiere }}</p>
                        <p class="text-xs text-gray-400 mt-1 truncate">{{ $prof->email }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">📞 {{ $prof->telephone }}</p>
                    </div>
                </div>
                <div class="flex gap-2 mt-4 pt-4 border-t border-gray-50">
                    <a href="{{ route('professeurs.show', $prof) }}"
                       class="flex-1 text-center text-xs text-blue-600 hover:text-blue-800 font-medium py-1.5 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                        Voir
                    </a>
                    @role('Admin,Censeur')
                    <a href="{{ route('professeurs.edit', $prof) }}"
                       class="flex-1 text-center text-xs text-amber-600 hover:text-amber-800 font-medium py-1.5 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                        Modifier
                    </a>
                    @endrole
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-xl border border-gray-100 p-10 text-center">
                <p class="text-4xl mb-2">👨‍🏫</p>
                <p class="text-gray-400">Aucun professeur trouvé.</p>
            </div>
        @endforelse
    </div>

    @if($professeurs->hasPages())
        <div class="mt-5">{{ $professeurs->links() }}</div>
    @endif
</div>
@endsection