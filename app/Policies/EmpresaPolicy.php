<?php

namespace App\Policies;

use App\Models\Empresa;
use App\Models\User;

class EmpresaPolicy
{
    /**
     * Determina si el usuario puede ver la empresa.
     */
    public function view(User $user, Empresa $empresa): bool
    {
        return (int) $user->id === (int) $empresa->id_user;
    }

    /**
     * Determina si el usuario puede actualizar la empresa.
     */
    public function update(User $user, Empresa $empresa): bool
    {
        return (int) $user->id === (int) $empresa->id_user;
    }

    /**
     * Determina si el usuario puede eliminar la empresa.
     */
    public function delete(User $user, Empresa $empresa): bool
    {
        return (int) $user->id === (int) $empresa->id_user;
    }
}
