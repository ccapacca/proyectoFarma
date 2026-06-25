<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión.');
        }

        $user = auth()->user();

        if (!$user->hasRole($roles)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        if (!$user->isActive()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tu cuenta está suspendida. Contacta con soporte.');
        }

        return $next($request);
    }
}
