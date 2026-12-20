<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

/**
 * Organization admins manage trainers and employees of their own organization only.
 * The super admin passes every check through Gate::before.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::OrganizationAdmin;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::OrganizationAdmin;
    }

    public function update(User $user, User $model): bool
    {
        return $this->manages($user, $model);
    }

    public function delete(User $user, User $model): bool
    {
        return $this->manages($user, $model);
    }

    private function manages(User $user, User $model): bool
    {
        return $user->role === UserRole::OrganizationAdmin
            && $model->organization_id === $user->organization_id
            && in_array($model->role, UserRole::assignableBy($user->role), true);
    }
}
