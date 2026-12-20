<?php

namespace App\Services\Import;

use App\Enums\AuditAction;
use App\Enums\DepartmentRole;
use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Organization;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Services\Users\UserManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Creates employee accounts from a CSV file. The import is all-or-nothing:
 * if any row is invalid, nothing is created and all problems are reported at once.
 */
class EmployeeImporter
{
    public function __construct(
        private EmployeeCsvParser $parser,
        private UserManager $users,
        private AuditLogger $audit,
    ) {}

    /**
     * @throws CsvImportException
     */
    public function import(string $contents, Organization $organization, ?Department $department = null, bool $sendInvitations = true): EmployeeImportResult
    {
        $rows = $this->parser->parse($contents);

        $errors = $this->validate($rows);

        if ($errors !== []) {
            return new EmployeeImportResult(errors: $errors);
        }

        $created = DB::transaction(function () use ($rows, $organization, $department): array {
            $created = [];

            foreach ($rows as $row) {
                $user = $this->users->create([
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'email' => $row['email'],
                    'role' => UserRole::Employee,
                    'organization_id' => $organization->id,
                ], sendInvitation: false);

                $department?->members()->attach($user->id, ['role' => DepartmentRole::Employee->value]);
                $created[] = $user;
            }

            $this->audit->log(AuditAction::UsersImported, $department ?? $organization, newValues: [
                'count' => count($created),
                'department_id' => $department?->id,
            ]);

            return $created;
        });

        // Only after the commit, so no invitation is sent for a rolled-back import.
        if ($sendInvitations) {
            foreach ($created as $user) {
                $this->users->invite($user);
            }
        }

        return new EmployeeImportResult(created: count($created));
    }

    /**
     * @param  list<array{line: int, first_name: string, last_name: string, email: string}>  $rows
     * @return array<int, list<string>>
     */
    private function validate(array $rows): array
    {
        $errors = [];
        $seen = [];

        $existing = User::withTrashed()
            ->whereIn('email', array_column($rows, 'email'))
            ->pluck('email')
            ->flip();

        foreach ($rows as $row) {
            $validator = Validator::make($row, [
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'string', 'email', 'max:255'],
            ]);

            $messages = $validator->errors()->all();

            if ($row['email'] !== '' && isset($existing[$row['email']])) {
                $messages[] = __('Účet s e-mailom :email už existuje.', ['email' => $row['email']]);
            }

            if ($row['email'] !== '' && isset($seen[$row['email']])) {
                $messages[] = __('E-mail :email je v súbore viackrát (riadok :line).', ['email' => $row['email'], 'line' => $seen[$row['email']]]);
            }

            $seen[$row['email']] ??= $row['line'];

            if ($messages !== []) {
                $errors[$row['line']] = $messages;
            }
        }

        return $errors;
    }
}
