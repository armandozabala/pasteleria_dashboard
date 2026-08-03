<?php

namespace App\Policies;

use App\Models\Presupuesto;
use App\Models\User;

class PresupuestoPolicy
{
    public function view(User $user, Presupuesto $presupuesto)
    {
        return $user->id === $presupuesto->user_id;
    }

    public function update(User $user, Presupuesto $presupuesto)
    {
        return $user->id === $presupuesto->user_id;
    }

    public function delete(User $user, Presupuesto $presupuesto)
    {
        return $user->id === $presupuesto->user_id;
    }
}
