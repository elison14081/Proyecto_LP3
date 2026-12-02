<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::get('/productos', [AdminController::class, 'productos'])->name('productos');
    Route::get('/productos/crear', [AdminController::class, 'crearProducto'])->name('productos.crear');
    Route::post('/productos', [AdminController::class, 'guardarProducto'])->name('productos.guardar');
    Route::get('/productos/{id}/editar', [AdminController::class, 'editarProducto'])->name('productos.editar');
    Route::put('/productos/{id}', [AdminController::class, 'actualizarProducto'])->name('productos.actualizar');
    Route::delete('/productos/{id}', [AdminController::class, 'eliminarProducto'])->name('productos.eliminar');
    Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('pedidos');
    Route::post('/pedidos/{id}/estado', [AdminController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
    Route::get('/reportes/csv', [AdminController::class, 'exportarCsv'])->name('reportes.csv');
});

Route::middleware(['auth', 'role:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/productos', [ClienteController::class, 'productos'])->name('productos');
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::post('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::post('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    Route::post('/carrito/confirmar', [CarritoController::class, 'procesarCompra'])->name('carrito.confirmar');
    Route::get('/pedidos', [ClienteController::class, 'pedidos'])->name('pedidos');
    Route::get('/pedidos/{id}', [ClienteController::class, 'show'])->name('pedidos.show');
    Route::get('/pedidos/{id}/comprobante', [ClienteController::class, 'comprobante'])->name('pedidos.comprobante');
    Route::post('/pedidos/{id}/cancelar', [ClienteController::class, 'cancelar'])->name('pedidos.cancelar');
    Route::get('/formulario', [ClienteController::class, 'create'])->name('formulario');
    Route::post('/guardar', [ClienteController::class, 'store'])->name('guardar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
