<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Autorise seulement les rôles indiqués.
     * Exemple : ->middleware('role:structure,operateur,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $utilisateur = $request->user();

        if (! $utilisateur || ! in_array($utilisateur->role, $roles, true)) {
            abort(403, "Cette page n'est pas accessible avec ton compte.");
        }

        return $next($request);
    }
}
