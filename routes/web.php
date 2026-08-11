<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InventarioFController;
use App\Http\Controllers\GananciasController;
use App\Http\Controllers\VentasController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\StockController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
/// rutas de inventario
Route::get('/Inventario', [InventarioFController::class, 'index'])->name('Inventario');
Route::get('/ListarProductos', [InventarioFController::class, 'ListarProductos']);
Route::post('/GuardarP', [InventarioFController::class, 'GuardarProductos']);
Route::post('/EliminarProductos', [InventarioFController::class, 'EliminarProductos']);
Route::post('/ActualizarProducto', [InventarioFController::class, 'ActualizarProducto']);
// Nuevas rutas para Excel
Route::post('ImportarExcel', [InventarioFController::class, 'ImportarExcel']);
Route::get('/exportar-productos', [InventarioFController::class, 'exportar']);

/// rutas de factura
//Guardar clientes GuardarClientes
Route::post('GuardarClientes', [ClienteController::class, 'GuardarClientes']);
Route::post('BusquedaProducto', [ClienteController::class, 'BusquedaProducto']);
Route::get('VerificacionCliente', [ClienteController::class, 'VerificacionCliente']);
Route::post('GuardarFacturas', [ClienteController::class, 'GuardarFacturas']);

///7 rutas de stock
Route::get('/Stock', [StockController::class, 'Stock'])->name('Stock');  
Route::get('ListarProductosStock', [StockController::class, 'ListarProductosStock']);

///rutas de ventas 
Route::get('/Ventas', [VentasController::class, 'Ventas'])->name('Ventas');  
Route::get('/ListarFacturas', [VentasController::class, 'ListarFacturas']);
Route::post('/facturas/descargar-pdf', [VentasController::class, 'DescargarPDF']);
Route::post('/devolver-producto', [VentasController::class, 'devolverProducto']);


// Rutas de ganacias 
Route::get('/Ganancias', [GananciasController::class, 'index'])->name('Ganancias');  
Route::get('/dashboard-data', [GananciasController::class, 'getData']);
Route::get('/PromedioDeDatos', [GananciasController::class, 'PromedioDeDatos']);
Route::get('/getMonthlyEarnings', [GananciasController::class, 'getMonthlyEarnings']);
require __DIR__.'/auth.php';  

