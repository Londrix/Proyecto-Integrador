<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursosServicio extends Model
{
    use HasFactory;

 
    protected $table = 'recursos_servicio';

  
    protected $primaryKey = 'id_recursos_servicio';

   
    public $timestamps = true;

   
    protected $fillable = [
        'monto_inicial',
        'flujo_mensual',
        'costos_fijos',
        'empresa_id'
    ];

   
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id', 'id');
    }
}
