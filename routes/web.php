<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', "login")->name('login');
Route::view('/registro', "registro")->name('registro');
Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');

Route::post('/validar-registro', [LoginController::class, 'register'])->name('validar-registro');
Route::post('/iniciar-sesion', [LoginController::class, 'login'])->name('iniciar-sesion');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/oferta', [OfertaController::class, 'create']);
Route::post('/oferta', [OfertaController::class, 'store'])->name('oferta.store');

Route::get('/nombre', function(){
    return view('nombre');
});

Route::get('/materiales', function(){
    return view('materiales');
});

Route::get('/recursos', function(){
    return view('recursos');
});

Route::get('/preguntas-frecuentes', function(){
    return view('preguntasRespuestas');
});

Route::get('/terminos', function(){
    return view('terminos');
});

Route::get('/editarPerfil', function(){
    return view('editarPerfil');
});

Route::get('/empresas', function(){
    return view('empresas');
});

Route::get('/Perfil', function(){
    return view('Perfil');
});

Route::get('/calculos', function(){
    return view('calculos');
});

Route::get('/resumen', function(){
    return view('resumen');
});

Route::get('/calculoServicio', function(){
    return view('calculoServicio');
});