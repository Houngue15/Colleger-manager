{{-- resources/views/salaires/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Salaires')
@section('header', 'Gestion des salaires')

@section('content')
<div class="py-4 space-y-5">

    {{-- KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Professeurs configurés</p>
            <p class="text-3xl font-bold text-blue-600">{{ $nbProfesseurs }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Masse salariale / mois</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalBrut, 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400">FCFA</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total versé (année)</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($totalVerse, 0, ',', ' ') }}</p>
            <p class="text-xs text-gray-400">FCFA</p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="flex flex-wrap gap-3 items-end justify-between">
        <form method="GET" class="flex flex-wrap gap-2 items-end">
            <select name="annee_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($annees as $a)
                    <option value="{{ $a->annee_id }}" {{ $annee?->annee_id == $a->annee_id ? 'selected' : '' }}>
                        {{ $a->libelle }} {{ $a->active ? '✅' : '' }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nom du professeur..."
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-48">
            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition">🔍</button>
        </form>
        <a href="{{ route('salaires.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
            ➕ Configurer un salaire
        </a>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Professeur</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Matière</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Salaire / mois</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Indemnités</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Total / mois</th>
                    <th class="text-center px-4 py-3 text-gray-500 font-medium">Mois payés</th>
                    <th class="text-right px-4 py-3 text-gray-500 font-medium">Total versé</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($grilles as $grille)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center font-bold text-green-700 text-xs flex-shrink-0">
                                    {{ strtoupper(substr($grille->professeur->nom_prof, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $grille->professeur->nom_complet }}</p>
                                    <p class="text-xs text-gray-400">{{ $grille->anneeScolaire->libelle }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $grille->professeur->matiere?->nom_matiere ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-gray-800">
                            {{ number_format($grille->salaire_mensuel, 0, ',', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-right text-blue-600">
                            {{ $grille->indemnites > 0 ? '+' . number_format($grille->indemnites, 0, ',', ' ') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-gray-800">
                            {{ number_format((float)$grille->salaire_mensuel + (float)$grille->indemnites, 0, ',', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-bold
                                {{ $grille->mois_payes >= 9 ? 'bg-green-100 text-green-700' : ($grille->mois_payes > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500') }}">
                                {{ $grille->mois_payes }}/9
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-green-600">
                            {{ number_format($grille->total_verse, 0, ',', ' ') }}
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('salaires.show', $grille) }}"
                               class="text-blue-600 hover:text-blue-800 text-xs font-medium whitespace-nowrap">
                                Détail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">👨‍🏫</p>
                            <p>Aucune grille de salaire configurée.</p>
                            <a href="{{ route('salaires.create') }}" class="text-blue-600 hover:underline text-sm mt-1 inline-block">
                                Configurer le premier →
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($grilles->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $grilles->links() }}</div>
        @endif
    </div>
</div>
@endsection