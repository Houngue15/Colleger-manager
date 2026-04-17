<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de vérification des rôles.
 *
 * Usage dans les routes :
 *   Route::middleware('role:Admin')->group(...)
 *   Route::middleware('role:Admin,Manager')->group(...)
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->role) {
            abort(403, "Votre compte n'a pas de rôle assigné. Contactez l'administrateur.");
        }

        if (! in_array($user->role->nom_role, $roles)) {
            abort(403, "Vous n'avez pas les permissions nécessaires pour accéder à cette page.");
        }

        return $next($request);
    }
}
