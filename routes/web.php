<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\TerminosController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\MaterialesController;
use App\Http\Controllers\ResumenController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ProductoController;

//esta es la ruta principal de la aplicacion
Route::get('/', function () {
    return view('welcome');
});

// Rutas para autenticación
Route::view('/login', "auth.login")->name('login');
Route::view('/registro', "auth.registro")->name('registro');

Route::post('/validar-registro', [LoginController::class, 'register'])
    ->name('validar-registro');

Route::post('/iniciar-sesion', [LoginController::class, 'login'])
    ->name('iniciar-sesion');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

//ruta del dashboard
Route::view('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

//rutas del controlador de ofertas
Route::get('/oferta', [OfertaController::class, 'index'])
    ->name('oferta.index');

Route::post('/oferta', [OfertaController::class, 'guardar'])
    ->name('oferta.guardar');

Route::get('/oferta/{id}', [OfertaController::class, 'show'])
    ->name('oferta.show');

Route::put('/oferta/{id}', [OfertaController::class, 'update'])
    ->name('oferta.update');

Route::delete('/oferta/{id}', [OfertaController::class, 'destroy'])
    ->name('oferta.destroy');


// Rutas para el perfil de usuario
Route::middleware(['auth'])->group(function () {

    Route::get('/Perfil', [PerfilController::class, 'show'])
        ->name('perfil.show');

    Route::get('/perfil/editar', [PerfilController::class, 'edit'])
        ->name('perfil.edit');

    Route::put('/Perfil', [PerfilController::class, 'update'])
        ->name('perfil.update');
});


// Rutas para la gestión de empresas
Route::get('/nombre', [EmpresaController::class, 'index'])
    ->name('empresa.index');

Route::post('/nombre', [EmpresaController::class, 'guardar'])
    ->name('empresa.guardar');

// Rutas para la gestión de materiales
Route::get('/materiales', [MaterialesController::class, 'index'])->name('materiales');
Route::post('/materiales/guardar', [MaterialesController::class, 'guardar'])->name('materiales.guardar');

//rutas del controlador de finanzas con las vistas de recursos 
Route::get('/recursos', [FinanzasController::class, 'index'])
    ->name('recursos.index');

Route::post('/recursos-producto/guardar', [FinanzasController::class, 'guardarProducto'])->name('recursos.producto.guardar');
Route::post('/recursos-servicio/guardar', [FinanzasController::class, 'guardarServicio'])->name('recursos.servicio.guardar');

// Ruta para mostrar las preguntas frecuentes
Route::get('/preguntas-frecuentes', function () {
    return view('preguntasRespuestas');
});


//rutas de los calculos 
Route::get('/calculos-producto', [ProductoController::class, 'index'])->name('calculos.producto');
Route::post('/calculos-producto', [ProductoController::class, 'calcular'])->name('calculos.producto.guardar');
Route::get('/calculos-servicio', [ServicioController::class, 'index'])->name('calculos.servicio');
Route::post('/calculos-servicio/calcular', [ServicioController::class, 'calcularServicio'])->name('calculos.servicio.calcular');

// Ruta para mostrar el resumen final
Route::get('/resumen', [ResumenController::class, 'index'])->name('resumen');
Route::get('/resumen/pdf', [ResumenController::class, 'generarPDF'])->name('resumen.pdf');

// Ruta para mostrar los términos y condiciones
Route::get('/terminos', [TerminosController::class, 'index'])
    ->name('terminos');

Route::post('/terminos/aceptar', [TerminosController::class, 'aceptar'])
    ->name('terminos.aceptar');

Route::get('/proceso', function () {
    return view('proceso');
})->name('proceso');