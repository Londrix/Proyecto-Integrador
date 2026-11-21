<?php

namespace App\Policies;

use App\Models\Oferta;
use App\Models\User;

class OfertaPolicy
{
    /**
     * Determina si el usuario autenticado es dueño de la oferta a través de la empresa.
     */
    public function view(User $user, Oferta $oferta): bool
    {
        return $oferta->empresa && (int) $user->id === (int) $oferta->empresa->id_user;
    }

    public function update(User $user, Oferta $oferta): bool
    {
        return $oferta->empresa && (int) $user->id === (int) $oferta->empresa->id_user;
    }

    public function delete(User $user, Oferta $oferta): bool
    {
        return $oferta->empresa && (int) $user->id === (int) $oferta->empresa->id_user;
    }
}
