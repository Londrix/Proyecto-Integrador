<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfertaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/registro', function(){
    return view('registro');
});

Route::get('/login', function(){
    return view('login');
});

Route::get('/dashboard', function(){
    return view('dashboard');
});

Route::post('/dashboard', function(){
    return view('dashboard');
});

Route::get('/oferta', [OfertaController::class, 'create']);
Route::post('/oferta', [OfertaController::class, 'store'])->name('oferta.store');

Route::get('/empresa', function(){
    return view('empresa');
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