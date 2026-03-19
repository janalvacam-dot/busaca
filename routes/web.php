<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PerfilController;

/*
 Rutas Públicas y de Autenticación
*/
Route::get('login', [UsuarioController::class, 'showLoginForm'])->name('login');
Route::post('login', [UsuarioController::class, 'login'])->name('login.post');
Route::post('logout', [UsuarioController::class, 'logout'])->name('logout');

Route::get('/', function () {
    // Redirección inteligente: Si ya entró, al inventario; si no, al login.
    return auth()->check() ? redirect()->route('Inicio.index') : redirect()->route('login');
});

/*
 Rutas Protegidas (Sistema)
*/
Route::middleware(['auth'])->group(function () {

     
     // Ruta específica para el historial (Debe ir antes del resource para evitar conflictos)
     Route::get('mantenimientos/historial', [MantenimientoController::class, 'historial'])->name('mantenimientos.historial');

    
    Route::resource('inventarios', InventarioController::class);
    
    Route::resource('mantenimientos', MantenimientoController::class);
    
    Route::resource('clientes', ClienteController::class);
    
    Route::resource('usuarios', UsuarioController::class);
    
    Route::resource('Inicio', InicioController::class);
    
    Route::get('/perfiles', [PerfilController::class, 'index'])->name('perfiles.index');

    Route::put('/perfiles/{id_usuario}', [PerfilController::class, 'update'])->name('perfil.update');

    // Ruta para recibir los escaneos de celular o pistola
    Route::get('/escanear-qr/{codigo}', [App\Http\Controllers\InventarioController::class, 'escanear'])->name('qr.escanear');

    // Ruta para el formulario de búsqueda con pistola
    Route::get('/buscar-maquina-qr', [App\Http\Controllers\InventarioController::class, 'buscarPorQr'])->name('inventarios.buscarQr');
});
