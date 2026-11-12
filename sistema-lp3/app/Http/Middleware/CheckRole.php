<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Maneja la verificacion del rol del usuario.
     * Si no esta autenticado, redirige al login.
     * Si no tiene el rol permitido, muestra error 403.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Si el usuario no ha iniciado sesion, lo enviamos al login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Verificamos si el rol del usuario esta entre los roles permitidos
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Acceso denegado: No tienes permisos para acceder a esta seccion.');
        }

        return $next($request);
    }
}
