<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;

/**
 * Departments are managed by the admin of their organization. Trainers may view the departments they teach.
 */
class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::OrganizationAdmin;
    }

    public function view(User $user, Department $department): bool
    {
        if ($this->isAdminOf($user, $department)) {
            return true;
        }

        return $user->canTeach() && $department->trainers()->whereKey($user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::OrganizationAdmin;
    }

    public function update(User $user, Department $department): bool
    {
        return $this->isAdminOf($user, $department);
    }

    public function delete(User $user, Department $department): bool
    {
        return $this->isAdminOf($user, $department);
    }

    private function isAdminOf(User $user, Department $department): bool
    {
        return $user->role === UserRole::OrganizationAdmin && $department->organization_id === $user->organization_id;
    }
}
