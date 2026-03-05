<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;
    protected $table = 'empresa';
    protected $primaryKey = 'id_empresa';
    protected $fillable = [
        'nombre',
        'giro',
        'id_usuario'
    ];

    public function usuario()
    {
        return $this->hasMany(Usuario::class, 'id_empresa', 'id_empresa');
    }
    public $timestamps = false;

}
