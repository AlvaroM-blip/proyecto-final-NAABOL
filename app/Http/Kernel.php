<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // Middlewares globales
    ];

    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        ],
        
        'api' => [
            // Middlewares de API
        ],
    ];
    
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.admin' => \App\Http\Middleware\AuthAdminMiddleware::class,
        'admin.only' => \App\Http\Middleware\AdminOnlyMiddleware::class,
        'supervisor.restrictions' => \App\Http\Middleware\SupervisorRestrictionsMiddleware::class,
    ];
}