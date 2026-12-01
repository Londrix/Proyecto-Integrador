<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulacionDia extends Model
{
    use HasFactory;

    protected $table = 'simulacion_dias';

    protected $fillable = [
        'id_empresa',
        'id_oferta',
        'numero_dia',
        'capital_inicial',
        'inversion_materiales',
        'capital_sobrante',
        'costos_fijos_dia',
        'unidades_producidas',
        'unidades_vendidas',
        'costo_unitario',
        'precio_venta',
        'ingresos_ventas',
        'costo_total_operativo',
        'utilidad_neta',
        'capital_acumulado',
        'estado',
    ];

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }

    public function oferta(): BelongsTo
    {
        return $this->belongsTo(Oferta::class, 'id_oferta', 'id_oferta');
    }
}
