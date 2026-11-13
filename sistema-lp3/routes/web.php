<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Pagina publica de bienvenida
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard comun para usuarios autenticados
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Rutas del modulo Administrador
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::get('/formulario', [AdminController::class, 'create'])->name('formulario');
    Route::post('/guardar', [AdminController::class, 'store'])->name('guardar');
});

// Rutas del modulo Cliente
Route::middleware(['auth', 'role:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/productos', [ClienteController::class, 'productos'])->name('productos');
    Route::get('/pedidos', [ClienteController::class, 'pedidos'])->name('pedidos');
    Route::get('/formulario', [ClienteController::class, 'create'])->name('formulario');
    Route::post('/guardar', [ClienteController::class, 'store'])->name('guardar');
});

// Rutas de perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
