<?php

namespace App\Policies;

use App\Models\GastoFijo;
use App\Models\User;

class GastoFijoPolicy
{
    public function update(User $user, GastoFijo $gastoFijo): bool
    {
        return $user->id === $gastoFijo->user_id;
    }

    public function delete(User $user, GastoFijo $gastoFijo): bool
    {
        return $user->id === $gastoFijo->user_id;
    }
}
