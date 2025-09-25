<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AuthAdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Verificar si está logueado
        if (!Session::has('admin_ci')) {
            return redirect()->route('admin.login')->with('error', 'Debes iniciar sesión');
        }

        // Si es supervisor, redirigir según su regional
        if (Session::get('admin_role') === 'Supervisor') {
            $regional = Session::get('admin_regional');
            $currentRoute = $request->route()->getName();
            
            // Mapear regionales a sus rutas permitidas
            $regionalRoutes = [
                'REGIONAL LA PAZ' => [
                    'admin.regional.lapaz',
                    'admin.regional.lapaz.data', 
                    'admin.regional.lapaz.exportLapaz',
                    'admin.logout'
                ],
                'REGIONAL SANTA CRUZ' => [
                    'admin.regional.santacruz',
                    'admin.regional.santacruz.data',
                    'admin.regional.santacruz.export', 
                    'admin.logout'
                ],
                'REGIONAL COCHABAMBA' => [
                    'admin.regional.cochabamba',
                    'admin.regional.cochabamba.data',
                    'admin.regional.cochabamba.export',
                    'admin.logout'
                ],
                'REGIONAL BENI' => [
                    'admin.regional.beni',
                    'admin.regional.beni.data',
                    'admin.regional.beni.export',
                    'admin.logout'
                ],
            ];

            // Si está accediendo al dashboard, redirigir a su regional
            if ($currentRoute === 'admin.dashboard') {
                switch ($regional) {
                    case 'REGIONAL LA PAZ':
                        return redirect()->route('admin.regional.lapaz');
                    case 'REGIONAL SANTA CRUZ':
                        return redirect()->route('admin.regional.santacruz');
                    case 'REGIONAL COCHABAMBA':
                        return redirect()->route('admin.regional.cochabamba');
                    case 'REGIONAL BENI':
                        return redirect()->route('admin.regional.beni');
                }
            }

            // Verificar si la ruta actual está permitida para su regional
            if (isset($regionalRoutes[$regional]) && !in_array($currentRoute, $regionalRoutes[$regional])) {
                // No tiene acceso a esta ruta, redirigir a su regional
                switch ($regional) {
                    case 'REGIONAL LA PAZ':
                        return redirect()->route('admin.regional.lapaz')
                                       ->with('error', 'No tienes permisos para acceder a esta sección');
                    case 'REGIONAL SANTA CRUZ':
                        return redirect()->route('admin.regional.santacruz')
                                       ->with('error', 'No tienes permisos para acceder a esta sección');
                    case 'REGIONAL COCHABAMBA':
                        return redirect()->route('admin.regional.cochabamba')
                                       ->with('error', 'No tienes permisos para acceder a esta sección');
                    case 'REGIONAL BENI':
                        return redirect()->route('admin.regional.beni')
                                       ->with('error', 'No tienes permisos para acceder a esta sección');
                }
            }
        }

        return $next($request);
    }
}