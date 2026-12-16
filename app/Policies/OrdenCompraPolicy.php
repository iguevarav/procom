<?php

namespace App\Policies;

use App\Models\OrdenCompra;
use App\Models\User;

class OrdenCompraPolicy
{
    public function update(User $user, OrdenCompra $orden): bool
    {
        return $orden->estado === 'pendiente';
    }

    public function delete(User $user, OrdenCompra $orden): bool
    {
        return $orden->estado === 'pendiente';
    }

    public function approve(User $user, OrdenCompra $orden): bool
    {
        return $user->isAdministrator() && $orden->estado === 'pendiente';
    }
}
