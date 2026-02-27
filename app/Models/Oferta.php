<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    use HasFactory;

   
    protected $table = 'oferta';

  
    protected $primaryKey = 'id_oferta';

   
    protected $fillable = [
        'tipo_oferta',
        'nombre',
        'descripcion',
        'margen_ganancia',
        'costo_total',
        'precio_venta',
        'empresa_id'
    ];

   
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }
}