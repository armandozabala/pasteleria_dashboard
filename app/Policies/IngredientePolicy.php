<?php

namespace App\Policies;

use App\Models\Ingrediente;
use App\Models\User;

class IngredientePolicy
{
    public function view(User $user, Ingrediente $ingrediente)
    {
        return $user->id === $ingrediente->user_id;
    }

    public function update(User $user, Ingrediente $ingrediente)
    {
        return $user->id === $ingrediente->user_id;
    }

    public function delete(User $user, Ingrediente $ingrediente)
    {
        return $user->id === $ingrediente->user_id;
    }
}
