<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calculo extends Model
{
    protected $fillable = [
        'costo',
        'cantidad',
        'margen',
        'costo_unidad',
        'precio_venta',
        'ingreso_total'
    ];

    
}

