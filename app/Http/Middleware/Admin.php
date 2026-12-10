<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Deja pasar solo a los usuarios con rol de administrador (role_id = 2).
     * El resto vuelve a la portada.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->esAdmin()) {
            return $next($request);
        }

        return redirect('/')->withError('No tienes permiso para entrar en el panel de administración.');
    }
}
