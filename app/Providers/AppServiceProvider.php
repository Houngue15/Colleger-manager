<?php

namespace App\Providers;

use App\Http\Middleware\CheckPermission;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // ── Directives Blade personnalisées ───────────────────────────────────

        /**
         * @role('Admin') ... @endrole
         * Affiche le contenu uniquement si l'utilisateur a le rôle spécifié.
         *
         * Usage dans les vues :
         *   @role('Admin')
         *       <a href="{{ route('users.index') }}">Gérer les utilisateurs</a>
         *   @endrole
         *
         *   @role('Admin,Manager')
         *       <button>Inscrire un élève</button>
         *   @endrole
         */
        Blade::directive('role', function (string $roles) {
            return "<?php if(auth()->check() && auth()->user()->role && in_array(auth()->user()->role->nom_role, explode(',', {$roles}))): ?>";
        });

        Blade::directive('endrole', function () {
            return '<?php endif; ?>';
        });

        /**
         * @permission('edit') ... @endpermission
         * Affiche le contenu selon la matrice de permissions.
         *
         * Usage dans les vues :
         *   @permission('edit')
         *       <a href="{{ route('eleves.edit', $eleve) }}">Modifier</a>
         *   @endpermission
         *
         *   @permission('delete')
         *       <form method="POST" action="{{ route('eleves.destroy', $eleve) }}">
         *           @method('DELETE')
         *           <button>Supprimer</button>
         *       </form>
         *   @endpermission
         */
        Blade::directive('permission', function (string $permission) {
            return "<?php if(\\App\\Http\\Middleware\\CheckPermission::userCan({$permission})): ?>";
        });

        Blade::directive('endpermission', function () {
            return '<?php endif; ?>';
        });
    }
}
