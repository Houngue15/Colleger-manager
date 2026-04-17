{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('header', 'Gestion des utilisateurs')

@section('content')
<div class="py-4">

    <div class="flex justify-end mb-5">
        <a href="{{ route('users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition">
            ➕ Nouvel utilisateur
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Nom</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Email</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Rôle</th>
                    <th class="text-left px-5 py-3 text-gray-500 font-medium">Créé le</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700 text-xs">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-medium text-gray-800">{{ $user->name }}</span>
                                @if($user->id === auth()->id())
                                    <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-full">Vous</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $user->email }}</td>
                        <td class="px-5 py-3">
                            @php
                                $roleColors = [
                                    'Admin'       => 'bg-red-100 text-red-700',
                                    'Manager'     => 'bg-blue-100 text-blue-700',
                                    'Censeur'     => 'bg-purple-100 text-purple-700',
                                    'Directeur'   => 'bg-amber-100 text-amber-700',
                                    'Surveillant' => 'bg-gray-100 text-gray-600',
                                ];
                                $cls = $roleColors[$user->role?->nom_role] ?? 'bg-gray-100 text-gray-500';
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $cls }}">
                                {{ $user->role?->nom_role ?? 'Sans rôle' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <div class="flex gap-3 justify-end">
                                <a href="{{ route('users.edit', $user) }}"
                                   class="text-amber-600 hover:text-amber-800 text-xs font-medium">Modifier</a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          onsubmit="return confirm('Supprimer {{ $user->name }} ?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:text-red-700 text-xs font-medium">Supprimer</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection