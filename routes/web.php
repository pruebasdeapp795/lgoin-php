<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\UserLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login/admin', [AdminLoginController::class, 'showLoginForm'])->name('login.admin');
Route::post('/login/admin', [AdminLoginController::class, 'login']); 
Route::post('/logout/admin', [AdminLoginController::class, 'logout'])->name('logout.admin');


Route::get('/login/user', [UserLoginController::class, 'showLoginForm'])->name('login.user');
Route::post('/login/user', [UserLoginController::class, 'login']);
Route::post('/logout/user', [UserLoginController::class, 'logout'])->name('logout.user');

Route::middleware(['role:admin,admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Gestión Completa de Inspecciones (Configuración)
    Route::get('/admin/inspecciones', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'index'])->name('admin.inspecciones.index');
    Route::post('/admin/inspecciones/area', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'storeArea'])->name('admin.inspecciones.area.store');
    Route::post('/admin/inspecciones/tipo', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'storeTipo'])->name('admin.inspecciones.tipo.store');
    Route::post('/admin/inspecciones/pregunta', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'storePregunta'])->name('admin.inspecciones.pregunta.store');
    Route::post('/admin/inspecciones/area/{area}/sync', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'syncArea'])->name('admin.inspecciones.area.sync');

    // Deletes
    Route::delete('/admin/inspecciones/pregunta/{pregunta}', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'destroyPregunta'])->name('admin.inspecciones.pregunta.destroy');
    Route::delete('/admin/inspecciones/area/{area}', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'destroyArea'])->name('admin.inspecciones.area.destroy');
    Route::delete('/admin/inspecciones/tipo/{tipo}', [App\Http\Controllers\Admin\ConfigInspeccionController::class, 'destroyTipo'])->name('admin.inspecciones.tipo.destroy');
});

Route::middleware(['role:user,user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});

// Rutas Públicas de Reportes
Route::get('/inspecciones', [App\Http\Controllers\InspeccionController::class, 'index'])->name('inspecciones.index');
Route::get('/inspecciones/reporte/{inspeccion}', [App\Http\Controllers\InspeccionController::class, 'show'])->name('inspecciones.show');
Route::get('/inspecciones/galeria/{inspeccion}', [App\Http\Controllers\InspeccionController::class, 'galeria'])->name('inspecciones.galeria');

// Rutas de Inspección Protegidas (Creación y APIs)
Route::middleware(['auth:user,admin'])->group(function () {
    Route::get('/inspecciones/create', [App\Http\Controllers\InspeccionController::class, 'create'])->name('inspecciones.create');
    Route::get('/api/inspecciones/areas/{area}/tipos-chequeo', [App\Http\Controllers\InspeccionController::class, 'getTiposChequeo']);
    Route::get('/api/inspecciones/tipos-chequeo/preguntas', [App\Http\Controllers\InspeccionController::class, 'getPreguntas']);
    Route::post('/inspecciones', [App\Http\Controllers\InspeccionController::class, 'store'])->name('inspecciones.store');
});
Route::get('/', function () {
    return view('inicio.index');
});