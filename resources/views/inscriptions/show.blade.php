{{-- resources/views/inscriptions/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détail inscription')
@section('header', "Détail de l'inscription")

@section('content')
<div class="py-4 max-w-2xl space-y-5">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-semibold text-gray-700">📋 Informations</h3>
            <div class="flex gap-2">
                <a href="{{ route('inscriptions.edit', $inscription) }}"
                   class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-4 py-1.5 rounded-lg text-sm transition">
                    ✏️ Modifier
                </a>
                <form method="POST" action="{{ route('inscriptions.destroy', $inscription) }}"
                      onsubmit="return confirm('Supprimer cette inscription ?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-4 py-1.5 rounded-lg text-sm transition">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
        </div>

        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Élève</dt>
                <dd>
                    <a href="{{ route('eleves.show', $inscription->eleve) }}"
                       class="font-semibold text-blue-600 hover:underline">
                        {{ $inscription->eleve->nom_complet }}
                    </a>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $inscription->eleve->matricule }}</p>
                </dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Année scolaire</dt>
                <dd class="font-semibold text-gray-800">{{ $inscription->anneeScolaire->libelle }}</dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Classe</dt>
                <dd class="font-semibold text-gray-800">{{ $inscription->classe->nom_classe }}</dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Série</dt>
                <dd class="font-semibold text-gray-800">{{ $inscription->serie->nom_serie }}</dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Statut</dt>
                <dd>
                    @php
                        $statutColors = [
                            'Inscrit'   => 'bg-green-100 text-green-700',
                            'Transféré' => 'bg-blue-100 text-blue-700',
                            'Abandonné' => 'bg-red-100 text-red-700',
                            'Diplômé'   => 'bg-purple-100 text-purple-700',
                        ];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statutColors[$inscription->statut] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $inscription->statut }}
                    </span>
                </dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Frais d'inscription</dt>
                <dd class="font-semibold text-gray-800">
                    @if($inscription->frais_inscription)
                        {{ number_format($inscription->frais_inscription, 0, ',', ' ') }} FCFA
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </dd>
            </div>

            <div class="bg-gray-50 rounded-lg p-3">
                <dt class="text-xs text-gray-400 uppercase font-semibold mb-1">Date d'inscription</dt>
                <dd class="text-gray-700">{{ $inscription->created_at?->format('d/m/Y à H:i') ?? '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('inscriptions.index') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm transition">
            ← Retour à la liste
        </a>
        <a href="{{ route('eleves.show', $inscription->eleve) }}"
           class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-5 py-2 rounded-lg text-sm transition">
            👨‍🎓 Voir la fiche élève
        </a>
    </div>
</div>
@endsection