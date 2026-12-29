<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        if (!$user->actif) {
            abort(403, 'Votre compte est désactivé.');
        }

        $rolesAutorises = explode('|', $roles);

        if (!in_array($user->role, $rolesAutorises)) {
            abort(403, 'Accès interdit.');
        }

        return $next($request);
    }
}
