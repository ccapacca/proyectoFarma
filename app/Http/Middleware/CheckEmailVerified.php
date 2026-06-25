<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status === 'registrado') {
            return redirect()->route('verification.notice')
                ->with('warning', 'Por favor verifica tu correo electrónico para continuar.');
        }

        return $next($request);
    }
}
