<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Daftar is a single-user notebook: a record may only be touched by the user
 * who owns it. One policy covers every model using the BelongsToUser trait.
 */
class OwnedModelPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $model): bool
    {
        return $model->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Model $model): bool
    {
        return $model->isOwnedBy($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $model->isOwnedBy($user);
    }

    public function restore(User $user, Model $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return false;
    }
}
