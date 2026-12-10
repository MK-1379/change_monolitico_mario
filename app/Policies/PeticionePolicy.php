<?php

namespace App\Policies;

use App\Models\Peticione;
use App\Models\User;

class PeticionePolicy
{
    /**
     * Se ejecuta antes que cualquier otro método.
     * Si el usuario es admin, puede hacerlo todo (devuelve true).
     * Si devuelve null, Laravel sigue con el método concreto (update, delete...).
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->esAdmin()) {
            return true;
        }

        return null;
    }

    // Cualquiera puede ver el listado de peticiones
    public function viewAny(?User $user): bool
    {
        return true;
    }

    // Cualquiera puede ver una petición
    public function view(?User $user, Peticione $peticione): bool
    {
        return true;
    }

    // Cualquier usuario con sesión puede crear peticiones
    public function create(User $user): bool
    {
        return true;
    }

    // Solo el autor puede editar su petición
    public function update(User $user, Peticione $peticione): bool
    {
        return $peticione->user_id == $user->id;
    }

    // Solo el autor puede eliminar su petición
    public function delete(User $user, Peticione $peticione): bool
    {
        return $peticione->user_id == $user->id;
    }

    public function restore(User $user, Peticione $peticione): bool
    {
        return false;
    }

    public function forceDelete(User $user, Peticione $peticione): bool
    {
        return false;
    }
}
