{{-- resources/views/eleves/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier élève')
@section('header', 'Modifier un élève')

@section('content')
<div class="py-4 max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form method="POST" action="{{ route('eleves.update', $eleve) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="nom_eleve" value="{{ old('nom_eleve', $eleve->nom_eleve) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('nom_eleve') border-red-400 @enderror">
                    @error('nom_eleve') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" name="prenom_eleve" value="{{ old('prenom_eleve', $eleve->prenom_eleve) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('prenom_eleve') border-red-400 @enderror">
                    @error('prenom_eleve') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sexe <span class="text-red-500">*</span></label>
                    <select name="sexe" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="Masculin" {{ old('sexe', $eleve->sexe) === 'Masculin' ? 'selected' : '' }}>👦 Masculin</option>
                        <option value="Féminin"  {{ old('sexe', $eleve->sexe) === 'Féminin'  ? 'selected' : '' }}>👧 Féminin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date de naissance <span class="text-red-500">*</span></label>
                    <input type="date" name="date_naissance" value="{{ old('date_naissance', $eleve->date_naissance->format('Y-m-d')) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lieu de naissance <span class="text-red-500">*</span></label>
                    <input type="text" name="lieu_naissance" value="{{ old('lieu_naissance', $eleve->lieu_naissance) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adresse <span class="text-red-500">*</span></label>
                    <input type="text" name="adresse" value="{{ old('adresse', $eleve->adresse) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du tuteur</label>
                    <input type="text" name="tuteur" value="{{ old('tuteur', $eleve->tuteur) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone du tuteur</label>
                    <input type="text" name="telephone_tuteur" value="{{ old('telephone_tuteur', $eleve->telephone_tuteur) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                @if($eleve->photo)
                    <div class="flex items-center gap-3 mb-2">
                        <img src="{{ asset('storage/' . $eleve->photo) }}" class="w-14 h-14 rounded-lg object-cover border">
                        <p class="text-xs text-gray-400">Photo actuelle — téléversez une nouvelle pour la remplacer</p>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    💾 Mettre à jour
                </button>
                <a href="{{ route('eleves.show', $eleve) }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection