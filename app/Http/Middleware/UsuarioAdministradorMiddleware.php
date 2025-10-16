<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UsuarioAdministradorMiddleware
{
    
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth::user()->rol == 1) {
            return $next($request);
            } else {
                return redirect()->route('inicio');
            }
        } else {
            Auth::logout();
            return redirect()->route('inicio');
        }
    }
}
