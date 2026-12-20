<?php

namespace Database\Seeders;

use App\Enums\ClassroomRole;
use App\Enums\UserRole;
use App\Models\School;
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
        $school = School::updateOrCreate(
            ['slug' => 'demo-firma'],
            ['name' => 'Demo firma s.r.o.', 'city' => 'Bratislava', 'is_active' => true],
        );

        $this->user('admin@cysa.test', 'Systémový', 'Administrátor', UserRole::SuperAdmin, null);
        $this->user('firma@cysa.test', 'Eva', 'Horváthová', UserRole::SchoolAdmin, $school);
        $teacher = $this->user('skolitel@cysa.test', 'Peter', 'Novák', UserRole::Teacher, $school);

        $classroom = $school->classrooms()->firstOrCreate(['name' => 'Obchodné oddelenie']);
        $classroom->members()->syncWithoutDetaching([$teacher->id => ['role' => ClassroomRole::Teacher->value]]);

        $students = [
            ['Jakub', 'Kováč'], ['Lucia', 'Vargová'], ['Tomáš', 'Tóth'],
            ['Natália', 'Nagyová'], ['Martin', 'Baláž'], ['Simona', 'Molnárová'],
        ];

        foreach ($students as $index => [$firstName, $lastName]) {
            $student = $this->user('zamestnanec'.($index + 1).'@cysa.test', $firstName, $lastName, UserRole::Student, $school);
            $classroom->members()->syncWithoutDetaching([$student->id => ['role' => ClassroomRole::Student->value]]);
        }
    }

    private function user(string $email, string $firstName, string $lastName, UserRole $role, ?School $school): User
    {
        return User::updateOrCreate(['email' => $email], [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'password' => 'password',
            'role' => $role,
            'school_id' => $school?->id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
