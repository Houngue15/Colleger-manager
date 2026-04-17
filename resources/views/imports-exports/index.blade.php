{{-- resources/views/imports-exports/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Import / Export')
@section('header', 'Import & Export')

@section('content')
<div class="py-4 space-y-5">

    {{-- Erreurs d'import --}}
    @if(session('erreurs_import'))
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <p class="text-amber-700 font-semibold mb-2">⚠️ Lignes ignorées lors de l'import :</p>
            <ul class="text-xs text-amber-600 space-y-1 list-disc list-inside">
                @foreach(session('erreurs_import') as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── EXPORTS ─────────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-1">📤 Exporter</h3>
        <p class="text-sm text-gray-400 mb-5">Téléchargez les données en fichier Excel (.xlsx)</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Export élèves --}}
            <div class="border border-gray-100 rounded-xl p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    👨‍🎓
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 mb-0.5">Liste des élèves</p>
                    <p class="text-xs text-gray-400 mb-3">
                        Matricule, nom, prénom, sexe, naissance, tuteur, classe actuelle
                    </p>
                    <a href="{{ route('exports.eleves') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-medium transition">
                        📥 Télécharger Excel
                    </a>
                </div>
            </div>

            {{-- Export professeurs --}}
            <div class="border border-gray-100 rounded-xl p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    👨‍🏫
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 mb-0.5">Liste des professeurs</p>
                    <p class="text-xs text-gray-400 mb-3">
                        Nom, prénom, sexe, email, téléphone, matière, coefficient
                    </p>
                    <a href="{{ route('exports.professeurs') }}"
                       class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-medium transition">
                        📥 Télécharger Excel
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- ── IMPORTS ──────────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-1">📥 Importer</h3>
        <p class="text-sm text-gray-400 mb-5">
            Importez en masse depuis un fichier Excel.
            Téléchargez d'abord le modèle, remplissez-le puis importez-le.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Import élèves --}}
            <div class="border border-gray-100 rounded-xl p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        👨‍🎓
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Importer des élèves</p>
                        <a href="{{ route('imports.modele-eleves') }}"
                           class="text-xs text-blue-600 hover:underline">
                            📋 Télécharger le modèle Excel
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('imports.eleves') }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Fichier Excel (.xlsx)</label>
                        <input type="file" name="fichier" accept=".xlsx,.xls" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-400
                                   file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 file:cursor-pointer">
                        @error('fichier') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="bg-blue-50 rounded-lg p-3 text-xs text-blue-700">
                        <strong>Colonnes attendues (ligne 1 = en-têtes) :</strong><br>
                        Nom · Prénom · Sexe · Date Naissance (JJ/MM/AAAA) · Lieu Naissance · Adresse · Tuteur · Téléphone Tuteur
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-xs font-medium transition">
                        ⬆️ Lancer l'import
                    </button>
                </form>
            </div>

            {{-- Import professeurs --}}
            <div class="border border-gray-100 rounded-xl p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                        👨‍🏫
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Importer des professeurs</p>
                        <a href="{{ route('imports.modele-professeurs') }}"
                           class="text-xs text-green-600 hover:underline">
                            📋 Télécharger le modèle Excel
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('imports.professeurs') }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Fichier Excel (.xlsx)</label>
                        <input type="file" name="fichier" accept=".xlsx,.xls" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-400
                                   file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-700 file:cursor-pointer">
                    </div>

                    <div class="bg-green-50 rounded-lg p-3 text-xs text-green-700">
                        <strong>Colonnes attendues :</strong><br>
                        Nom · Prénom · Sexe · Email · Téléphone · Matière (nom exact en base)
                    </div>

                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-xs font-medium transition">
                        ⬆️ Lancer l'import
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection