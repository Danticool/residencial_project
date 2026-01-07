<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPorteroPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si es admin, puede acceder a todo
        if (auth()->user() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // Si es portero, validar rutas permitidas
        if (auth()->user() && auth()->user()->isPortero()) {
            $routeName = $request->route()->getName();

            // Rutas permitidas para portero: dashboard, crear y listar visitantes, listar residentes
            $allowedRoutes = [
                'dashboard',
                'visitantes.index',
                'visitantes.create',
                'visitantes.store',
                'visitantes.show',
                'residentes.index',
                'residentes.show',
            ];

            if (!in_array($routeName, $allowedRoutes)) {
                abort(403, 'No tienes permiso para acceder a esta sección.');
            }
        }

        return $next($request);
    }
}
