<?php

namespace App\Policies;

use App\Models\Peticione;
use App\Models\User;

class PeticionePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->esAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Peticione $peticione): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Peticione $peticione): bool
    {
        return $peticione->user_id == $user->id;
    }
    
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
