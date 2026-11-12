<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArtesanoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Ruta publica de bienvenida para invitados
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Ruta principal comun para usuarios autenticados
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ==========================================
// Rutas del Modulo Administrador
// Protegidas con middleware auth y rol admin
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::get('/categorias/crear', [AdminController::class, 'createCategoria'])->name('categoria.create');
    Route::post('/categorias', [AdminController::class, 'storeCategoria'])->name('categoria.store');
});

// ==========================================
// Rutas del Modulo Artesano
// Protegidas con middleware auth y rol artesano
// ==========================================
Route::middleware(['auth', 'role:artesano'])->prefix('artesano')->name('artesano.')->group(function () {
    Route::get('/dashboard', [ArtesanoController::class, 'dashboard'])->name('dashboard');
    Route::get('/productos', [ArtesanoController::class, 'productos'])->name('productos');
    Route::get('/productos/crear', [ArtesanoController::class, 'createProducto'])->name('producto.create');
    Route::post('/productos', [ArtesanoController::class, 'storeProducto'])->name('producto.store');
});

// ==========================================
// Rutas del Modulo Cliente / Comprador
// Protegidas con middleware auth y rol cliente
// ==========================================
Route::middleware(['auth', 'role:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
    Route::get('/pedidos', [ClienteController::class, 'pedidos'])->name('pedidos');
    Route::get('/pedidos/crear', [ClienteController::class, 'createPedido'])->name('pedido.create');
    Route::post('/pedidos', [ClienteController::class, 'storePedido'])->name('pedido.store');
});

// Rutas de perfil de usuario
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
