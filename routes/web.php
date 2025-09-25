<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnosCursoController;
use App\Http\Controllers\LoginAlumnoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Middleware\AuthAdminMiddleware;
use App\Http\Controllers\RegionalController;

// ... rutas básicas igual que antes

Route::get('/', function () {
    return view('login');
});

Route::post('/login', [LoginAlumnoController::class, 'login'])->name('login.ci');
Route::get('/mis-cursos/{ci}', [LoginAlumnoController::class, 'verCursos'])->name('mis.cursos');
Route::get('/alumnocurso', [AlumnosCursoController::class, 'index']);

// Login admin
Route::get('/admin/login', function () {
    return view('admin-login');
})->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Dashboard principal
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(AuthAdminMiddleware::class)
    ->name('admin.dashboard');

Route::middleware(AuthAdminMiddleware::class)->group(function () {

    // Rutas para Admins - SIN RESTRICCIÓN POR AHORA
    Route::get('/admin/admins', [DashboardController::class, 'admins'])->name('admin.admins');
    Route::get('/admin/admins/create', [DashboardController::class, 'createAdmin'])->name('admin.create');
    Route::post('/admin/admins', [DashboardController::class, 'storeAdmin'])->name('admin.store');
    Route::get('/admin/admins/{ci}/edit', [DashboardController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/admin/admins/{ci}', [DashboardController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/admin/admins/{ci}', [DashboardController::class, 'deleteAdmin'])->name('admin.delete');
    
    // Rutas para Alumnos - SIN RESTRICCIÓN POR AHORA
    Route::get('/admin/alumnos', [DashboardController::class, 'alumnos'])->name('admin.alumnos');
    Route::get('/admin/alumnos/create', [DashboardController::class, 'createAlumno'])->name('admin.alumnos.create');
    Route::post('/admin/alumnos', [DashboardController::class, 'storeAlumno'])->name('admin.alumnos.store');
    Route::get('/admin/alumnos/{ci}/edit', [DashboardController::class, 'editAlumno'])->name('admin.alumnos.edit');
    Route::put('/admin/alumnos/{ci}', [DashboardController::class, 'updateAlumno'])->name('admin.alumnos.update');
    Route::delete('/admin/alumnos/{ci}', [DashboardController::class, 'deleteAlumno'])->name('admin.alumnos.delete');

    // Rutas para Cursos Generales - SIN RESTRICCIÓN POR AHORA
    Route::get('/admin/cursos', [DashboardController::class, 'cursos'])->name('admin.cursos');
    Route::get('/admin/cursos/create', [DashboardController::class, 'createCurso'])->name('admin.cursos.create');
    Route::post('/admin/cursos', [DashboardController::class, 'storeCurso'])->name('admin.cursos.store');
    Route::post('/admin/cursos/import', [DashboardController::class, 'importExcel'])->name('admin.cursos.import');
    Route::get('/admin/cursos/dataAlumnosCurso', [DashboardController::class, 'dataAlumnosCurso'])->name('admin.cursos.data');
    Route::post('/admin/cursos/export', [DashboardController::class, 'exportExcel'])->name('admin.cursos.export');
    Route::get('/admin/cursos/{id}/edit', [DashboardController::class, 'editCurso'])->name('admin.cursos.edit');
    Route::put('/admin/cursos/{id}', [DashboardController::class, 'updateCurso'])->name('admin.cursos.update');
    Route::delete('/admin/cursos/{id}', [DashboardController::class, 'deleteCurso'])->name('admin.cursos.delete');

    // Notificaciones - SIN RESTRICCIÓN POR AHORA
    Route::get('/admin/notificaciones/3meses', function () {
        return view('admin.notificaciones-3meses');
    })->name('admin.notificaciones.3meses');
    Route::get('/admin/notificaciones/6meses', function () {
        return view('admin.notificaciones-6meses');
    })->name('admin.notificaciones.6meses');
    Route::get('/admin/notificaciones/vencidos', function () {
        return view('admin.notificaciones-vencidos');
    })->name('admin.notificaciones.vencidos');
    
    // Rutas principales de regionales
    Route::get('/admin/regional/lapaz', [RegionalController::class, 'lapaz'])->name('admin.regional.lapaz');
    Route::get('/admin/regional/santacruz', [RegionalController::class, 'santacruz'])->name('admin.regional.santacruz'); 
    Route::get('/admin/regional/cochabamba', [RegionalController::class, 'cochabamba'])->name('admin.regional.cochabamba');
    Route::get('/admin/regional/beni', [RegionalController::class, 'beni'])->name('admin.regional.beni');
    
    // DATA para DataTables
    Route::get('/admin/regional/lapaz/{area}/data', [RegionalController::class, 'lapazData'])->name('admin.regional.lapaz.data');
    Route::get('/admin/regional/santacruz/{area}/data', [RegionalController::class, 'santacruzData'])->name('admin.regional.santacruz.data');
    Route::get('/admin/regional/cochabamba/{area}/data', [RegionalController::class, 'cochabambaData'])->name('admin.regional.cochabamba.data');
    Route::get('/admin/regional/beni/{area}/data', [RegionalController::class, 'beniData'])->name('admin.regional.beni.data');
    
    // EXPORTS
    Route::post('/admin/regional/lapaz/{area}/export', [RegionalController::class, 'exportLapaz'])->name('admin.regional.lapaz.exportLapaz');
    Route::post('/admin/regional/santacruz/{area}/export', [RegionalController::class, 'exportSantacruz'])->name('admin.regional.santacruz.export');
    Route::post('/admin/regional/cochabamba/{area}/export', [RegionalController::class, 'exportCochabamba'])->name('admin.regional.cochabamba.export');
    Route::post('/admin/regional/beni/{area}/export', [RegionalController::class, 'exportBeni'])->name('admin.regional.beni.export');
    
    // Resto de rutas regionales
    Route::post('/admin/regional/reasignar', [RegionalController::class, 'reasignarAlumno'])->name('admin.regional.reasignar');
    Route::post('/admin/regional/depurar', [RegionalController::class, 'depurarAlumno'])->name('admin.regional.depurar');
    Route::post('/admin/regional/lapaz/import', [RegionalController::class, 'importExcel'])->name('admin.regional.lapaz.import');
    Route::post('/admin/regional/lapaz/areas', [RegionalController::class, 'createArea'])->name('regional.lapaz.createArea');
    Route::get('/admin/area/{area}/setting', [RegionalController::class, 'getAreaSetting']);
    Route::post('/admin/area/toggle-sms', [RegionalController::class, 'toggleSMS']);
    Route::put('/admin/regional/lapaz/{area}/rename', [RegionalController::class, 'renameArea']);
    Route::delete('/admin/regional/lapaz/{area}', [RegionalController::class, 'deleteArea']);
    Route::post('/admin/regional/lapaz/areas/reorder', [RegionalController::class, 'reorderAreas']);
    Route::put('/admin/regional/lapaz/{area}/codes', [RegionalController::class, 'updateCodigosPrioritarios']);
    Route::get('/admin/regional/lapaz/{area}/cargos', [RegionalController::class, 'getCargosPrioritarios'])->name('regional.lapaz.getCargos');
    Route::put('/admin/regional/lapaz/{area}/cargos', [RegionalController::class, 'updateCargosPrioritarios'])->name('regional.lapaz.updateCargos');
    
    // SANTA CRUZ
    Route::post('/admin/regional/santacruz/import', [RegionalController::class, 'importExcel'])->name('admin.regional.santacruz.import');
    Route::get('/admin/regional/santacruz/{area}/cargos', [RegionalController::class, 'getCargosPrioritarios']);
    Route::put('/admin/regional/santacruz/{area}/cargos', [RegionalController::class, 'updateCargosPrioritarios']);
    Route::put('/admin/regional/santacruz/{area}/codes', [RegionalController::class, 'updateCodigosPrioritarios']);
    Route::post('/admin/regional/santacruz/areas', [RegionalController::class, 'createArea']);
    Route::put('/admin/regional/santacruz/{area}/rename', [RegionalController::class, 'renameArea']);
    Route::delete('/admin/regional/santacruz/{area}', [RegionalController::class, 'deleteArea']);
    Route::post('/admin/regional/santacruz/areas/reorder', [RegionalController::class, 'reorderAreas']);
    
    // COCHABAMBA
    Route::get('/admin/regional/cochabamba/{area}/cargos', [RegionalController::class, 'getCargosPrioritarios']);
    Route::put('/admin/regional/cochabamba/{area}/cargos', [RegionalController::class, 'updateCargosPrioritarios']);
    Route::put('/admin/regional/cochabamba/{area}/codes', [RegionalController::class, 'updateCodigosPrioritarios']);
    Route::post('/admin/regional/cochabamba/areas', [RegionalController::class, 'createArea']);
    Route::put('/admin/regional/cochabamba/{area}/rename', [RegionalController::class, 'renameArea']);
    Route::delete('/admin/regional/cochabamba/{area}', [RegionalController::class, 'deleteArea']);
    Route::post('/admin/regional/cochabamba/areas/reorder', [RegionalController::class, 'reorderAreas']);
    
    // BENI
    Route::get('/admin/regional/beni/{area}/cargos', [RegionalController::class, 'getCargosPrioritarios']);
    Route::put('/admin/regional/beni/{area}/cargos', [RegionalController::class, 'updateCargosPrioritarios']);
    Route::put('/admin/regional/beni/{area}/codes', [RegionalController::class, 'updateCodigosPrioritarios']);
    Route::post('/admin/regional/beni/areas', [RegionalController::class, 'createArea']);
    Route::put('/admin/regional/beni/{area}/rename', [RegionalController::class, 'renameArea']);
    Route::delete('/admin/regional/beni/{area}', [RegionalController::class, 'deleteArea']);
    Route::post('/admin/regional/beni/areas/reorder', [RegionalController::class, 'reorderAreas']);
    
    Route::post('/admin/regional/depurar', [RegionalController::class, 'marcarDepurado']);
});

// Registro de alumnos
Route::get('/registro-alumno', [App\Http\Controllers\RegistroAlumnoController::class, 'showRegistroForm'])->name('registro.alumno');
Route::post('/registro-alumno', [App\Http\Controllers\RegistroAlumnoController::class, 'registrar'])->name('registro.alumno.post');
// RUTA DE PRUEBA - AGREGAR AL FINAL DE web.php
Route::get('/test-middleware', function () {
    return 'Middleware funciona!';
})->middleware('admin.only');