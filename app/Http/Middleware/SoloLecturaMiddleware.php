<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloLecturaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->user()->esConsultor()){

            if(
                $request->isMethod('post') ||
                $request->isMethod('put') ||
                $request->isMethod('delete')
            ){
                abort(403, 'No tienes permisos para modificar datos');
            }

        }

        return $next($request);
    }
}
