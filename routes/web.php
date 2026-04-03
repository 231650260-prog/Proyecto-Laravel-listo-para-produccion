<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Models\ActivityLog;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Ruta para ver los logs de actividad
Route::get('/actividad', function() {
    $logs = ActivityLog::with('user')->latest()->take(50)->get();
    return view('actividad.index', compact('logs'));
})->name('actividad.index');

// --- RUTAS PROTEGIDAS POR AUTH ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Exportar CSV (Práctica 16) [cite: 6]
    Route::post('/productos/exportar-csv', [ProductoController::class, 'exportarCsv'])->name('reportes.csv');

    // CRUD de Productos
    Route::resource('productos', ProductoController::class);

    // --- RUTAS DEL CARRITO (Práctica 18) --- [cite: 3, 4]
    // Ver el contenido del carrito 
    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');

// Ruta para ver el carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');

    // Actualizar cantidad 
    Route::patch('/carrito/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar'); 
    
    // Eliminar un producto específico 
    Route::delete('/carrito/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar'); 

    // Vaciar todo el carrito 
    Route::delete('/carrito-vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar'); 
});

require __DIR__.'/auth.php';