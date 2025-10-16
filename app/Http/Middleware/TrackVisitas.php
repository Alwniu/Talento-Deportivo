<?php

namespace App\Http\Middleware;

use App\Models\Visita;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitas
{
    
    public function handle(Request $request, Closure $next)
    {

        $ip = $request->ip();
        
        if (!Visita::where('visitor_ip', $ip)->exists()) {
        Visita::create(['visitor_ip'=>$ip]);
        }
        
        return $next($request);
    }
}
