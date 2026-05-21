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
        'precio',
        'id_empresa',
        'id_recursos_clave'
    ];


    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }

    
    public function recursoClave()
    {
        return $this->belongsTo(RecursosClave::class, 'id_recursos_clave', 'id_recursos_clave');
    }
}
