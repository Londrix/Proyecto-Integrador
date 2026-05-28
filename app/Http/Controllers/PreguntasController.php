<?php

namespace App\Http\Controllers;

class FAQController extends Controller
{
    //funcion index para mostrar la vista de preguntas frecuentes
    public function index()
    {
        return view('preguntasRespuestas');
    }
}