<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursosClave extends Model
{
    use HasFactory;

 
    protected $table = 'recursos_clave';

  
    protected $primaryKey = 'id_recursos_clave';

   
    public $timestamps = false;

   
    protected $fillable = [
        'fisicos',
        'humanos',
        'financieros',
        'id_empresa'
    ];

   
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }
}
