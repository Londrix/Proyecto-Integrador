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
        'oferta_id',
    ];

    /**
     * Relación: Mano de Obra pertenece a una Oferta.
     * * @return BelongsTo
     */
    public function oferta(): BelongsTo
    {
        // Parametros: (Modelo Relacionado, llave_foranea_local, llave_en_tabla_oferta)
        return $this->belongsTo(Oferta::class, 'oferta_id', 'id_oferta');
    }
}
