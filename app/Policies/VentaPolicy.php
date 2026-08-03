<?php

namespace App\Policies;

use App\Models\Venta;
use App\Models\User;

class VentaPolicy
{
    public function view(User $user, Venta $venta)
    {
        return $user->id === $venta->user_id;
    }

    public function update(User $user, Venta $venta)
    {
        return $user->id === $venta->user_id;
    }

    public function delete(User $user, Venta $venta)
    {
        return $user->id === $venta->user_id;
    }
}
