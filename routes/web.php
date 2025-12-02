<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; // ← AGREGAR ESTA LÍNEA
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Ruta de depuración: muestra el dashboard sin requerir autenticación
Route::get('/debug-dashboard', function () {
    return view('dashboard');
})->name('debug.dashboard');

// Rutas protegidas por login
Route::middleware('auth')->group(function () {

    // CRUD DE CARROS
    Route::get('/productos', [ProductController::class, 'index']);
    Route::post('/productos', [ProductController::class, 'store']);
    Route::get('/productos/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/productos/{id}', [ProductController::class, 'update']);
    Route::delete('/productos/{id}', [ProductController::class, 'destroy']);

    // CRUD DE CATEGORÍAS
    Route::resource('categorias', CategoryController::class)->only(['index','store','edit','update','destroy']);

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
