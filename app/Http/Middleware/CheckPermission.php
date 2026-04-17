<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de vérification des permissions par action.
 *
 * Usage :
 *   Route::middleware('permission:edit')->...
 *   Route::middleware('permission:delete')->...
 */
class CheckPermission
{
    /**
     * Matrice des permissions par rôle.
     * true = autorisé, false = refusé.
     */
    const PERMISSIONS = [
        'Admin' => [
            'view'   => true,
            'create' => true,
            'edit'   => true,
            'delete' => true,
            'export' => true,
        ],
        'Manager' => [
            'view'   => true,
            'create' => true,
            'edit'   => true,
            'delete' => false,
            'export' => true,
        ],
        'Censeur' => [
            'view'   => true,
            'create' => true,
            'edit'   => true,   // Peut modifier emploi du temps et professeurs
            'delete' => false,
            'export' => false,
        ],
        'Directeur' => [
            'view'   => true,
            'create' => false,
            'edit'   => false,
            'delete' => false,
            'export' => true,
        ],
        'Surveillant' => [
            'view'   => true,
            'create' => false,
            'edit'   => false,
            'delete' => false,
            'export' => false,
        ],
    ];

    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user || ! $user->role) {
            abort(403, "Accès refusé.");
        }

        $roleName    = $user->role->nom_role;
        $permissions = self::PERMISSIONS[$roleName] ?? [];

        if (empty($permissions[$permission])) {
            abort(403, "Vous n'avez pas la permission d'effectuer cette action.");
        }

        return $next($request);
    }

    /**
     * Méthode statique utilitaire pour vérifier une permission
     * depuis une vue Blade ou un controller.
     */
    public static function userCan(string $permission): bool
    {
        $user = auth()->user();

        if (! $user || ! $user->role) return false;

        $roleName    = $user->role->nom_role;
        $permissions = self::PERMISSIONS[$roleName] ?? [];

        return ! empty($permissions[$permission]);
    }
}
