<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Scolaire') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body class="bg-gray-50 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ──────────────────────────────────────────────────────────── --}}
    <aside class="w-64 bg-blue-900 text-white flex flex-col flex-shrink-0">

        <div class="px-6 py-5 border-b border-blue-800">
            <h1 class="text-xl font-bold tracking-wide">🏫 GestiÉcole</h1>
            <p class="text-blue-300 text-xs mt-1">Gestion scolaire privée</p>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">

            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                📊 Tableau de bord
            </x-nav-link>

            <div class="pt-3 pb-1">
                <p class="text-blue-400 text-xs uppercase font-semibold tracking-wider px-3">Scolarité</p>
            </div>

            <x-nav-link href="{{ route('eleves.index') }}" :active="request()->routeIs('eleves.*')">
                👨‍🎓 Élèves
            </x-nav-link>

            <x-nav-link href="{{ route('inscriptions.index') }}" :active="request()->routeIs('inscriptions.*')">
                📋 Inscriptions
            </x-nav-link>

            <x-nav-link href="{{ route('evaluations.index') }}" :active="request()->routeIs('evaluations.*')">
                📝 Évaluations
            </x-nav-link>

            <x-nav-link href="{{ route('notes.index') }}" :active="request()->routeIs('notes.*')">
                🎯 Notes
            </x-nav-link>

            <x-nav-link href="{{ route('trimestres.notes') }}" :active="request()->routeIs('trimestres.*')">
                📋 Notes par trimestre
            </x-nav-link>

            <x-nav-link href="{{ route('bulletins.index') }}" :active="request()->routeIs('bulletins.*')">
                📄 Bulletins PDF
            </x-nav-link>

            <x-nav-link href="{{ route('performances.index') }}" :active="request()->routeIs('performances.*')">
                📈 Performances
            </x-nav-link>

            <div class="pt-3 pb-1">
                <p class="text-blue-400 text-xs uppercase font-semibold tracking-wider px-3">Personnel</p>
            </div>

            <x-nav-link href="{{ route('professeurs.index') }}" :active="request()->routeIs('professeurs.*')">
                👨‍🏫 Professeurs
            </x-nav-link>

            <x-nav-link href="{{ route('emplois-temps.index') }}" :active="request()->routeIs('emplois-temps.*')">
                🗓️ Emploi du temps
            </x-nav-link>

            @role('Admin')
            <div class="pt-3 pb-1">
                <p class="text-blue-400 text-xs uppercase font-semibold tracking-wider px-3">Administration</p>
            </div>

            <x-nav-link href="{{ route('matieres.index') }}" :active="request()->routeIs('matieres.*')">
                📚 Matières
            </x-nav-link>

            <x-nav-link href="{{ route('annees-scolaires.index') }}" :active="request()->routeIs('annees-scolaires.*')">
                📅 Années scolaires
            </x-nav-link>

            <x-nav-link href="{{ route('compta.index') }}" :active="request()->routeIs('compta.*')">
                💰 Comptabilité
            </x-nav-link>

            <x-nav-link href="{{ route('salaires.index') }}" :active="request()->routeIs('salaires.*')">
                💵 Salaires
            </x-nav-link>

            <x-nav-link href="{{ route('imports-exports.index') }}" :active="request()->routeIs('imports-exports.*')">
                🔄 Import / Export
            </x-nav-link>

            <x-nav-link href="{{ route('users.index') }}" :active="request()->routeIs('users.*')">
                👥 Utilisateurs
            </x-nav-link>
            @endrole

        </nav>

        {{-- User footer --}}
        <div class="px-4 py-4 border-t border-blue-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-blue-300 text-xs">{{ auth()->user()->role->nom_role ?? '—' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Se déconnecter"
                        class="text-blue-300 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── Contenu principal ────────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Tableau de bord')</h2>
            <div class="flex items-center gap-3">
                @php $annee = \App\Models\AnneeScolaire::current(); @endphp
                @if($annee)
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                        📅 {{ $annee->libelle }}
                    </span>
                @else
                    <a href="{{ route('annees-scolaires.index') }}"
                       class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium hover:bg-amber-200 transition">
                        ⚠️ Aucune année active
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="text-sm text-gray-500 hover:text-blue-600 transition">
                    Mon profil
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                    <span>✅</span><span>{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-green-500 hover:text-green-700">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show"
                     class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <span>❌</span><span>{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700">✕</button>
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <p class="font-semibold mb-1">⚠️ Veuillez corriger les erreurs :</p>
                    <ul class="list-disc list-inside text-sm space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="flex-1 overflow-y-auto px-6 pb-6">
            @yield('content')
        </main>
    </div>
</div>

@livewireScripts
</body>
</html>