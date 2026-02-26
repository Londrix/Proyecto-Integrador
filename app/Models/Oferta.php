<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'oferta';

    // Llave primaria personalizada
    protected $primaryKey = 'id_oferta';

    // Campos que se pueden insertar de forma masiva
    protected $fillable = [
        'tipo_oferta',
        'nombre',
        'descripcion',
        'margen_ganancia',
        'costo_total',
        'precio_venta',
        'empresa_id'
    ];

    // Relación: una oferta pertenece a una empresa
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }
}
