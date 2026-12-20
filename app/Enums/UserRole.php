<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case OrganizationAdmin = 'organization_admin';
    case Trainer = 'trainer';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => __('Super administrátor'),
            self::OrganizationAdmin => __('Administrátor firmy'),
            self::Trainer => __('Školiteľ'),
            self::Employee => __('Zamestnanec'),
        };
    }

    /**
     * Name of the route the user lands on after login.
     */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::SuperAdmin => 'admin.dashboard',
            self::OrganizationAdmin => 'organization.dashboard',
            self::Trainer => 'trainer.dashboard',
            self::Employee => 'employee.dashboard',
        };
    }

    /**
     * Organization admins also teach, so they get every trainer ability.
     */
    public function canTeach(): bool
    {
        return in_array($this, [self::Trainer, self::OrganizationAdmin], true);
    }

    /**
     * Roles the given user may assign when creating or editing accounts.
     *
     * @return list<self>
     */
    public static function assignableBy(UserRole $actor): array
    {
        return match ($actor) {
            self::SuperAdmin => self::cases(),
            self::OrganizationAdmin => [self::Trainer, self::Employee],
            default => [],
        };
    }

    /**
     * Every role except the super admin must belong to an organization.
     */
    public function requiresOrganization(): bool
    {
        return $this !== self::SuperAdmin;
    }
}
