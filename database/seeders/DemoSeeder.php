<?php

namespace Database\Seeders;

use App\Enums\DepartmentRole;
use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo company with one account per role. All demo accounts use the password "password".
 * Courses, departments and results are added to this seeder as the modules are built.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $organization = Organization::updateOrCreate(
            ['slug' => 'demo-firma'],
            ['name' => 'Demo firma s.r.o.', 'city' => 'Bratislava', 'is_active' => true],
        );

        $this->user('admin@cysa.test', 'Systémový', 'Administrátor', UserRole::SuperAdmin, null);
        $this->user('firma@cysa.test', 'Eva', 'Horváthová', UserRole::OrganizationAdmin, $organization);
        $trainer = $this->user('skolitel@cysa.test', 'Peter', 'Novák', UserRole::Trainer, $organization);

        $department = $organization->departments()->firstOrCreate(['name' => 'Obchodné oddelenie']);
        $department->members()->syncWithoutDetaching([$trainer->id => ['role' => DepartmentRole::Trainer->value]]);

        $employees = [
            ['Jakub', 'Kováč'], ['Lucia', 'Vargová'], ['Tomáš', 'Tóth'],
            ['Natália', 'Nagyová'], ['Martin', 'Baláž'], ['Simona', 'Molnárová'],
        ];

        foreach ($employees as $index => [$firstName, $lastName]) {
            $employee = $this->user('zamestnanec'.($index + 1).'@cysa.test', $firstName, $lastName, UserRole::Employee, $organization);
            $department->members()->syncWithoutDetaching([$employee->id => ['role' => DepartmentRole::Employee->value]]);
        }
    }

    private function user(string $email, string $firstName, string $lastName, UserRole $role, ?Organization $organization): User
    {
        return User::updateOrCreate(['email' => $email], [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'password' => 'password',
            'role' => $role,
            'organization_id' => $organization?->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
