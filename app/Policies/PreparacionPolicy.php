<?php

namespace App\Policies;

use App\Models\Preparacion;
use App\Models\User;

class PreparacionPolicy
{
    public function view(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }

    public function update(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }

    public function delete(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }
}
