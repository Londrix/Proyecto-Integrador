<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursosProducto extends Model
{
    use HasFactory;

 
    protected $table = 'recursos_producto';

  
    protected $primaryKey = 'id_recursos_producto';

   
    public $timestamps = true;

   
    protected $fillable = [
        'monto_inicial',
        'costos_fijos',
        'empresa_id'
    ];

   
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id', 'id');
    }
}
