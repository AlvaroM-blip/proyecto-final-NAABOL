<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class AdminOnlyMiddleware
{
    public function handle($request, Closure $next)
    {
        // Verificar que esté logueado
        if (!Session::has('admin_ci')) {
            return redirect()->route('admin.login')->with('error', 'Debes iniciar sesión');
        }

        // Verificar que sea Administrador
        if (Session::get('admin_role') !== 'Administrador') {
            // Si es supervisor, redirigir a su regional
            $regional = Session::get('admin_regional');
            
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
                default:
                    return redirect()->route('admin.login')
                                   ->with('error', 'No tienes permisos para acceder a esta sección');
            }
        }

        return $next($request);
    }
}