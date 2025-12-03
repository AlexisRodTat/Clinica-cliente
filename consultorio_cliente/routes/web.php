<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\CheckPacienteSession;
use App\Http\Controllers\EstudiosSesionController;
use App\Http\Controllers\EstudioController;
use App\Http\Controllers\CarritoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/servicios/index', [App\Http\Controllers\EstudioController::class, 'listar']);

Route::get('index', function () {
    return view('index');
});

Route::get('register/crear', [App\Http\Controllers\RegisterController::class, 'crear']);

Route::post('register/guardar', [App\Http\Controllers\RegisterController::class, 'guardar']);

Route::get('/inicio/login', [LoginController::class, 'index'])->name('inicio.login');
Route::post('/inicio/login', [LoginController::class, 'login'])->name('inicio.login.post');

Route::middleware(['web', 'paciente.session'])->group(function () {
Route::get('serviciosconsesion/index', function () {
    return view('serviciosconsesion.index');
    })->name('servicios.sesion.index');

    Route::get('/serviciosconsesion/servicios', [App\Http\Controllers\EstudiosSesionController::class, 'listars'])->name('servicios.sesion.servicios');

    Route::get('/serviciosconsesion/{id}/ver', [EstudiosSesionController::class, 'editar'])->name('servicios.sesion.perfil');

    Route::get('/serviciosconsesion/historial/{id}', [EstudiosSesionController::class, 'historial'])
        ->name('servicios.sesion.historial');

    Route::get('/serviciosconsesion/carrito/verCarrito/{id_pacientes}', [CarritoController::class,'verCarrito'])->name('servicios.sesion.carrito');

    Route::post('/servicios/agregarItem/{idPaciente}/{carritoId}', [CarritoController::class, 'agregarItem'])->name('servicios.agregarItem');

    Route::delete('/carrito/eliminarItem/{idPaciente}/{carritoId}', [CarritoController::class, 'eliminarItem'])->name('carrito.eliminarItem');

    Route::post('/carrito/confirmarPedido/{idPaciente}/{carritoId}', [CarritoController::class, 'confirmarPedido'])->name('carrito.confirmarPedido');

    Route::get('/carrito/historialPedidos/{idPaciente}', [CarritoController::class, 'pedidos'])->name('pedidos.confirmado');


Route::post('/inicio/logout', [LoginController::class, 'logout'])->name('inicio.logout');
});