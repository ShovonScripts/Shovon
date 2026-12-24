<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base authorization policy for manageable content models.
 *
 * Matrix from docs/08-admin-control-center.md:
 * - viewAny / view / create / update: owner, editor
 * - publish / delete / restore / forceDelete: owner only
 */
abstract class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canEditContent($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->canEditContent($user);
    }

    public function create(User $user): bool
    {
        return $this->canEditContent($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->canEditContent($user);
    }

    public function publish(User $user, Model $model): bool
    {
        return $user->hasRole(RoleName::Owner->value);
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->hasRole(RoleName::Owner->value);
    }

    public function restore(User $user, Model $model): bool
    {
        return $user->hasRole(RoleName::Owner->value);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $user->hasRole(RoleName::Owner->value);
    }

    protected function canEditContent(User $user): bool
    {
        return $user->hasAnyRole([RoleName::Owner->value, RoleName::Editor->value]);
    }
}
