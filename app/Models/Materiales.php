<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiales extends Model
{
    use HasFactory;

    protected $table = 'materiales';
    protected $primaryKey = 'id_materiales';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'tipo',
        'cantidad',
        'cantidad_disponible',
        'vida_util_restante',
        'es_heredado',
        'unidad_medida',
        'precio',
        'costo_total',
        'id_empresa',
        'numero_dia',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }
}
