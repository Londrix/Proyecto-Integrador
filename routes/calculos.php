<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\CalculosController;

Route::get('/calculos', [CalculosController::class, 'index']);

Route::post('/calculos', [CalculosController::class, 'calcular']);
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


// ==========================
// INICIO
// ==========================

Route::get('/', function () {
    return view('welcome');
});


// ==========================
// PRODUCTO
// ==========================

// Mostrar vista de cálculos
Route::get('/calculos', [ProductoController::class, 'index'])
    ->name('producto.index');

// Realizar cálculos
Route::post('/calculos', [ProductoController::class, 'calcular'])
    ->name('producto.calcular');


// ==========================
// SERVICIO
// ==========================

// Mostrar vista de cálculo servicio
Route::get('/calculoServicio', [ServicioController::class, 'index'])
    ->name('servicio.index');

// Realizar cálculos servicio
Route::post('/calculoServicio', [ServicioController::class, 'calcular'])
    ->name('servicio.calcular');


// ==========================
// RESUMEN
// ==========================

Route::get('/resumen', function () {
    return view('resumen');
})->name('resumen');