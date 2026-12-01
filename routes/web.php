<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    LoginController, EmpresaController, OfertaController,
    FinanzasController, MaterialesController, ProductoController,
    ServicioController, ResumenController, PerfilController, TerminosController,
    DashboardController, SimulacionDiaController
};

// Rutas Públicas
Route::get('/', fn() => view('welcome'))->name('welcome');
Route::view('/login', 'auth.login')->name('login');
Route::view('/registro', 'auth.registro')->name('registro');
Route::view('/proceso', 'proceso')->name('proceso');

Route::post('/validar-registro', [LoginController::class, 'register'])
    ->middleware('throttle:6,1')
    ->name('validar-registro');

Route::post('/iniciar-sesion', [LoginController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('iniciar-sesion');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas Protegidas (Requieren Login Obligatorio)
Route::middleware(['auth'])->group(function () {
    // Dashboard dinámico con listado de empresas
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/seleccionar/{id}', [DashboardController::class, 'seleccionar'])->name('dashboard.seleccionar');
    Route::delete('/dashboard/empresa/{id}', [DashboardController::class, 'destroy'])->name('dashboard.empresa.destroy');

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil.show');
    Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    // Empresa
    Route::get('/empresa', [EmpresaController::class, 'index'])->name('empresa.index');
    Route::post('/empresa', [EmpresaController::class, 'guardar'])->name('empresa.guardar');
    Route::redirect('/nombre', '/empresa');

    // Oferta
    Route::get('/oferta', [OfertaController::class, 'index'])->name('oferta.index');
    Route::post('/oferta', [OfertaController::class, 'guardar'])->name('oferta.guardar');

    // Recursos Financieros
    Route::get('/recursos', [FinanzasController::class, 'index'])->name('recursos.index');
    Route::post('/recursos-producto/guardar', [FinanzasController::class, 'guardarProducto'])->name('recursos.producto.guardar');
    Route::post('/recursos-servicio/guardar', [FinanzasController::class, 'guardarServicio'])->name('recursos.servicio.guardar');

    // Materiales
    Route::get('/materiales', [MaterialesController::class, 'index'])->name('materiales');
    Route::post('/materiales/guardar', [MaterialesController::class, 'guardar'])->name('materiales.guardar');

    // Simuladores y Motores de Cálculo
    Route::get('/calculos-producto', [ProductoController::class, 'index'])->name('calculos.producto');
    Route::post('/calculos-producto', [ProductoController::class, 'calcular'])->name('calculos.producto.guardar');

    Route::get('/calculos-servicio', [ServicioController::class, 'index'])->name('calculos.servicio');
    Route::post('/calculos-servicio/calcular', [ServicioController::class, 'calcularServicio'])->name('calculos.servicio.calcular');

    // Resumen Ejecutivo y Exportación PDF
    Route::get('/resumen', [ResumenController::class, 'index'])->name('resumen');
    Route::get('/resumen/pdf', [ResumenController::class, 'generarPDF'])->name('resumen.pdf');

    // Mecánica de Avance de Jornada y Cierre de Días (Día 1 -> Día 2 -> Día N)
    Route::post('/simulacion/siguiente-dia', [SimulacionDiaController::class, 'siguienteDia'])->name('simulacion.siguiente-dia');
    Route::post('/simulacion/avanzar-dia', [SimulacionDiaController::class, 'siguienteDia'])->name('simulacion.avanzar');
    Route::get('/simulacion/historial', [SimulacionDiaController::class, 'historial'])->name('simulacion.historial');

    // Términos
    Route::get('/terminos', [TerminosController::class, 'index'])->name('terminos');
    Route::post('/terminos/aceptar', [TerminosController::class, 'aceptar'])->name('terminos.aceptar');
});
