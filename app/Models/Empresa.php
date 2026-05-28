<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Empresa extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'empresa';

    // Llave primaria personalizada
    protected $primaryKey = 'id_empresa';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'nombre',
        'giro',
        'id_user', 
    ];

    // Relación con el modelo User (un usuario tiene una empresa)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public $timestamps = true;
}
