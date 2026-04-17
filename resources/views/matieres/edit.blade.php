{{-- resources/views/matieres/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier matière')
@section('header', 'Modifier une matière')
@section('content')
<div class="py-4 max-w-xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('matieres.update', $matiere) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la matière <span class="text-red-500">*</span></label>
                <input type="text" name="nom_matiere" value="{{ old('nom_matiere', $matiere->nom_matiere) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nom_matiere') border-red-400 @enderror">
                @error('nom_matiere') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <input type="text" name="description_matiere" value="{{ old('description_matiere', $matiere->description_matiere) }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Coefficient <span class="text-red-500">*</span></label>
                <input type="number" name="coefficient" value="{{ old('coefficient', $matiere->coefficient) }}"
                    min="0.5" max="10" step="0.5"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @error('coefficient') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    💾 Mettre à jour
                </button>
                <a href="{{ route('matieres.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection