<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;

/**
 * Organizations are managed only by the super admin, who passes every check through Gate::before.
 */
class OrganizationPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Organization $organization): bool
    {
        return false;
    }

    public function delete(User $user, Organization $organization): bool
    {
        return false;
    }
}
