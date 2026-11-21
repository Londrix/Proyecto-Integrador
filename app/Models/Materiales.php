<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiales extends Model // Cambiado de Material a Materiales
{
    use HasFactory;

    protected $table = 'materiales';
    protected $primaryKey = 'id_materiales';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'tipo',
        'cantidad',
        'unidad_medida',
        'precio',
        'costo_total',
        'id_empresa',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }
}