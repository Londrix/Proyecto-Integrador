<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

  
    protected $table = 'usuario';


    protected $primaryKey = 'id_usuario';

   
    public $timestamps = false;

 
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'edad',
        'correo',
        'telefono',
        'password',
        'id_empresa'
    ];

    
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }
}