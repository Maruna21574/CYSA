<?php

namespace App\Enums;

/**
 * Role of a member inside a department (department_user.role).
 */
enum DepartmentRole: string
{
    case Trainer = 'trainer';
    case Employee = 'employee';

    public static function forUser(UserRole $role): self
    {
        return $role->canTeach() ? self::Trainer : self::Employee;
    }
}
