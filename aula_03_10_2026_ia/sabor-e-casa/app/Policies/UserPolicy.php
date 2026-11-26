<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Administradores não podem rebaixar a si mesmos (evita ficar sem admin). */
    public function changeRole(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->isNot($target);
    }

    public function delete(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->isNot($target);
    }
}
