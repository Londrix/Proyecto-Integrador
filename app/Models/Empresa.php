<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresa';
    protected $primaryKey = 'id_empresa';
    public $timestamps = true;

    /**
     * Atributos asignables de forma masiva (Protección OWASP Mass Assignment).
     */
    protected $fillable = [
        'nombre',
        'giro',
        'id_user',
    ];

    /**
     * Usuario propietario de la empresa (Tenant Isolation).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    /**
     * Ofertas comerciales de la empresa.
     */
    public function ofertas(): HasMany
    {
        return $this->hasMany(Oferta::class, 'id_empresa', 'id_empresa');
    }

    /**
     * Materiales registrados para la empresa.
     */
    public function materiales(): HasMany
    {
        return $this->hasMany(Materiales::class, 'id_empresa', 'id_empresa');
    }

    /**
     * Recursos financieros en caso de ser producto.
     */
    public function recursosProducto(): HasOne
    {
        return $this->hasOne(RecursosProducto::class, 'id_empresa', 'id_empresa');
    }

    /**
     * Recursos financieros en caso de ser servicio.
     */
    public function recursosServicio(): HasOne
    {
        return $this->hasOne(RecursosServicio::class, 'id_empresa', 'id_empresa');
    }

    /**
     * Historial de simulaciones por día de la empresa.
     */
    public function simulacionesDias(): HasMany
    {
        return $this->hasMany(SimulacionDia::class, 'id_empresa', 'id_empresa');
    }
}
