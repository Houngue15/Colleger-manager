{{-- resources/views/paiements/types.blade.php --}}
@extends('layouts.app')
@section('title', 'Types de contribution')
@section('header', 'Types de contribution')

@section('content')
<div class="py-4 grid grid-cols-1 lg:grid-cols-2 gap-5">

    {{-- Liste --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">Types existants</h3>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($types as $type)
                <div class="flex items-center justify-between px-5 py-4">
                    <div>
                        <p class="font-medium text-gray-800">{{ $type->libelle }}</p>
                        <p class="text-xs text-gray-400">
                            Concerne : <span class="font-medium">{{ $type->concerne }}</span>
                            @if($type->description)
                                · {{ $type->description }}
                            @endif
                        </p>
                        <p class="text-xs text-blue-500">{{ $type->contributions_count }} contribution(s)</p>
                    </div>
                    @if($type->contributions_count === 0)
                        <form method="POST" action="{{ route('compta.types.destroy', $type) }}"
                              onsubmit="return confirm('Supprimer ce type ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 text-xs">Supprimer</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="px-5 py-8 text-center text-gray-400 text-sm">Aucun type créé.</p>
            @endforelse
        </div>
    </div>

    {{-- Formulaire ajout --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">➕ Nouveau type</h3>
        <form method="POST" action="{{ route('compta.types.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Libellé <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" value="{{ old('libelle') }}"
                    placeholder="Ex: Frais de scolarité"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('libelle') border-red-400 @enderror">
                @error('libelle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Concerne <span class="text-red-500">*</span></label>
                <select name="concerne" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="eleve">👨‍🎓 Élève uniquement</option>
                    <option value="professeur">👨‍🏫 Professeur uniquement</option>
                    <option value="les deux">👥 Les deux</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <input type="text" name="description" value="{{ old('description') }}"
                    placeholder="Description courte (optionnel)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                ✅ Créer le type
            </button>
        </form>
    </div>

</div>

<div class="mt-2">
    <a href="{{ route('compta.index') }}" class="text-sm text-gray-500 hover:text-blue-600">← Retour à la comptabilité</a>
</div>
@endsection