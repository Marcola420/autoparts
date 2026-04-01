<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AllowLoginWhileLogged
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Permite acesso às rotas de login e registro mesmo estando logado
        return $next($request);
    }
}