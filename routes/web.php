
<?php

use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Página principal.
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Todas las rutas requieren autenticación.
Route::middleware('auth')->group(function () {

    // Panel principal.
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Módulo de productos.
    Route::resource('productos', ProductoController::class)
        ->except(['destroy']);

    // Módulo de movimientos de inventario.
    Route::get('/movimientos', [MovimientoController::class, 'index'])
        ->name('movimientos.index');

    Route::get('/movimientos/create', [MovimientoController::class, 'create'])
        ->name('movimientos.create');

    Route::post('/movimientos', [MovimientoController::class, 'store'])
        ->name('movimientos.store');

    // Administración de usuarios.
    Route::resource('users', UserController::class)
        ->except(['show']);

    // Perfil del usuario.
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Rutas de autenticación.
require __DIR__.'/auth.php';
