<?php

namespace App\Providers;

use App\Http\Middleware\CheckPermission;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // ── Gates basées sur les permissions de la matrice ────────────────────

        Gate::define('create-record', fn(User $user) =>
            CheckPermission::userCan('create')
        );

        Gate::define('edit-record', fn(User $user) =>
            CheckPermission::userCan('edit')
        );

        Gate::define('delete-record', fn(User $user) =>
            CheckPermission::userCan('delete')
        );

        Gate::define('export-data', fn(User $user) =>
            CheckPermission::userCan('export')
        );

        // ── Gates spécifiques par module ──────────────────────────────────────

        // Seuls Admin et Censeur peuvent modifier l'emploi du temps
        Gate::define('manage-emploi-temps', fn(User $user) =>
            $user->hasAnyRole(['Admin', 'Censeur'])
        );

        // Seuls Admin et Censeur peuvent gérer les professeurs
        Gate::define('manage-professeurs', fn(User $user) =>
            $user->hasAnyRole(['Admin', 'Censeur'])
        );

        // Seuls Admin et Manager peuvent gérer les inscriptions
        Gate::define('manage-inscriptions', fn(User $user) =>
            $user->hasAnyRole(['Admin', 'Manager'])
        );

        // Seul l'Admin peut gérer les utilisateurs
        Gate::define('manage-users', fn(User $user) =>
            $user->isAdmin()
        );

        // Seul l'Admin peut supprimer définitivement
        Gate::define('force-delete', fn(User $user) =>
            $user->isAdmin()
        );
    }
}
