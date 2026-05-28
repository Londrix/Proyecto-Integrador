<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManoObra extends Model
{
    use HasFactory;

    
    protected $table = 'mano_obra';

    protected $primaryKey = 'id_mano_obra';

   
    protected $fillable = [
        'horas_trabajo',
        'costo_hora',
        'subtotal',
        'id_oferta',
    ];

    
     
    public function oferta(): BelongsTo
    {
        // Relación: Una mano de obra pertenece a una oferta
        return $this->belongsTo(Oferta::class, 'oferta_id', 'id_oferta');
    }
}
