<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursosProducto extends Model
{
    use HasFactory;
    protected $primaryKey = 'id'; // La migración creó $table->id()
 
    protected $table = 'recursos_producto';   
    public $timestamps = true;

   
    protected $fillable = [
        'monto_inicial',
        'costos_fijos',
        'id_empresa'
    ];

   
    public function empresa()
{
    return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
}
}
