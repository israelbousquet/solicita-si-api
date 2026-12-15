<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Pode visualizar/atualizar apenas registros que está vinculado
     */
    public function view(User $user, User $model): bool
    {
        return $user->id === $model->id;
    }

    public function update(User $user, User $model): bool
    {
        return $user->id === $model->id;
    }
}
