<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isJefe();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isJefe();
    }

    // Administrador gestiona jefes y empleados; jefe solo empleados.
    public function update(User $user, User $target): bool
    {
        return $user->canManage($target);
    }

    public function delete(User $user, User $target): bool
    {
        return $user->id !== $target->id && $user->canManage($target);
    }
}
