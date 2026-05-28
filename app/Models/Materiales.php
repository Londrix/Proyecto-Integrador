<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

  
    protected $table = 'materiales';

    protected $primaryKey = 'id_materiales';


    public $timestamps = false;

    
    protected $fillable = [
        'nombre',
        'tipo',
        'cantidad',
        'unidad_medida',
        'precio',
        'id_empresa',
    ];


    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa');
    }


}
