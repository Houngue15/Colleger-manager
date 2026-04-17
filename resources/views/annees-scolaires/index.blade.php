{{-- resources/views/annees-scolaires/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Années scolaires')
@section('header', 'Gestion des années scolaires')

@section('content')
<div class="py-4">

    <div class="flex justify-end mb-5">
        <a href="{{ route('annees-scolaires.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
            ➕ Nouvelle année scolaire
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Année</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Période</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Inscriptions</th>
                    <th class="text-center px-5 py-3 text-gray-500 font-medium">Statut</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($annees as $annee)
                    <tr class="hover:bg-gray-50 {{ $annee->active ? 'bg-green-50' : '' }}">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                @if($annee->active)
                                    <span class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></span>
                                @endif
                                <span class="font-bold text-gray-800 text-base">{{ $annee->libelle }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-gray-500">
                            {{ $annee->date_debut->format('d/m/Y') }} → {{ $annee->date_fin->format('d/m/Y') }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="font-semibold text-gray-700">{{ $annee->inscriptions_count }}</span>
                            <span class="text-gray-400 text-xs">élève(s)</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($annee->active)
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                                    ✅ ACTIVE
                                </span>
                            @else
                                <form method="POST" action="{{ route('annees-scolaires.activer', $annee) }}" class="inline">
                                    @csrf
                                    <button class="px-3 py-1 bg-gray-100 hover:bg-green-100 text-gray-600 hover:text-green-700 rounded-full text-xs transition">
                                        Activer
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex gap-3 justify-end items-center">
                                <a href="{{ route('annees-scolaires.edit', $annee) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">
                                    Modifier
                                </a>
                                @if(! $annee->active && $annee->inscriptions_count === 0)
                                    <form method="POST" action="{{ route('annees-scolaires.destroy', $annee) }}"
                                          onsubmit="return confirm('Supprimer {{ $annee->libelle }} ?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:text-red-700 text-xs font-medium">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                            <p class="text-4xl mb-2">📅</p>
                            <p>Aucune année scolaire créée.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection