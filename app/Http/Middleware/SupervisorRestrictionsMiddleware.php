<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class SupervisorRestrictionsMiddleware
{
    public function handle($request, Closure $next)
    {
        // Solo aplicar restricciones si es supervisor
        if (Session::get('admin_role') === 'Supervisor') {
            
            // Bloquear métodos POST, PUT, DELETE (excepto export que es POST)
            $method = $request->method();
            $route = $request->route()->getName();
            
            // Permitir solo exports y datos
            $allowedPostRoutes = [
                'admin.regional.lapaz.exportLapaz',
                'admin.regional.santacruz.export',
                'admin.regional.cochabamba.export', 
                'admin.regional.beni.export'
            ];
            
            // Si es POST y no es una exportación permitida, denegar
            if ($method === 'POST' && !in_array($route, $allowedPostRoutes)) {
                return response()->json([
                    'error' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }
            
            // Bloquear PUT y DELETE completamente para supervisores
            if (in_array($method, ['PUT', 'DELETE'])) {
                return response()->json([
                    'error' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }
            
            // Verificar acceso por regional
            $regional = Session::get('admin_regional');
            $currentPath = $request->path();
            
            // Mapear regionales a sus paths permitidos
            $allowedPaths = [
                'REGIONAL LA PAZ' => 'admin/regional/lapaz',
                'REGIONAL SANTA CRUZ' => 'admin/regional/santacruz', 
                'REGIONAL COCHABAMBA' => 'admin/regional/cochabamba',
                'REGIONAL BENI' => 'admin/regional/beni'
            ];
            
            // Verificar si está accediendo a su regional correcta
            if (isset($allowedPaths[$regional])) {
                if (!str_contains($currentPath, $allowedPaths[$regional]) && 
                    !str_contains($currentPath, 'admin/logout')) {
                    
                    return redirect()->route($this->getRegionalRoute($regional))
                                   ->with('error', 'Solo tienes acceso a tu regional asignada');
                }
            }
        }
        
        return $next($request);
    }
    
    private function getRegionalRoute($regional)
    {
        switch ($regional) {
            case 'REGIONAL LA PAZ':
                return 'admin.regional.lapaz';
            case 'REGIONAL SANTA CRUZ':
                return 'admin.regional.santacruz';
            case 'REGIONAL COCHABAMBA':
                return 'admin.regional.cochabamba';
            case 'REGIONAL BENI':
                return 'admin.regional.beni';
            default:
                return 'admin.dashboard';
        }
    }
}