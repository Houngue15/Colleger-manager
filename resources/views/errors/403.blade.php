{{-- resources/views/errors/403.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé — Gestion Scolaire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-md w-full text-center">

        <div class="text-red-500 mb-4">
            <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Accès refusé</h1>
        <p class="text-gray-500 mb-2">Erreur 403</p>

        <p class="text-gray-600 mb-6">
            {{ $message ?? "Vous n'avez pas les permissions nécessaires pour accéder à cette page." }}
        </p>

        <div class="text-sm text-gray-400 mb-6">
            Connecté en tant que :
            <span class="font-semibold text-gray-600">{{ auth()->user()->name }}</span>
            <span class="ml-1 px-2 py-0.5 bg-gray-100 rounded-full text-xs">
                {{ auth()->user()->role->nom_role ?? 'Sans rôle' }}
            </span>
        </div>

        <div class="flex gap-3 justify-center">
            <a href="{{ url()->previous() }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                ← Retour
            </a>
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Tableau de bord
            </a>
        </div>
    </div>
</body>
</html>
