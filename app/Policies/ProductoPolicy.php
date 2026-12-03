<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    // Los tres roles pueden ver el listado (controlar existencias) y agregar productos.
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Producto $producto): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    // Editar un producto existente: solo jefe y administrador.
    public function update(User $user, Producto $producto): bool
    {
        return $user->isJefe();
    }
}
