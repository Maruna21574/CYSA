<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Renames tables, columns and stored role values to company terms. No data is removed.
 * Audit log action names and subjects stay as recorded - the log is append-only.
 */
return new class extends Migration
{
    /** @var array<string, string> */
    private const TABLES = [
        'schools' => 'organizations',
        'classrooms' => 'departments',
        'classroom_user' => 'department_user',
    ];

    /** @var array<string, string> */
    private const COLUMNS = [
        'school_id' => 'organization_id',
        'classroom_id' => 'department_id',
        'school_name' => 'organization_name',
        'teacher_name' => 'trainer_name',
    ];

    /** @var array<string, string> */
    private const ROLES = [
        'school_admin' => 'organization_admin',
        'teacher' => 'trainer',
        'student' => 'employee',
    ];

    /** @var array<string, string> Links stored in notifications. */
    private const PATHS = [
        '/school' => '/organization',
        '/teacher' => '/trainer',
        '/student' => '/employee',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $from => $to) {
            Schema::rename($from, $to);
        }

        $this->renameColumns(self::COLUMNS);
        $this->replaceRoles(self::ROLES);
        $this->replacePaths(self::PATHS);
    }

    public function down(): void
    {
        $this->replacePaths(array_flip(self::PATHS));
        $this->replaceRoles(array_flip(self::ROLES));
        $this->renameColumns(array_flip(self::COLUMNS));

        foreach (self::TABLES as $from => $to) {
            Schema::rename($to, $from);
        }
    }

    /**
     * @param  array<string, string>  $columns
     */
    private function renameColumns(array $columns): void
    {
        foreach (Schema::getTableListing(schemaQualified: false) as $table) {
            foreach ($columns as $from => $to) {
                if (Schema::hasColumn($table, $from)) {
                    Schema::table($table, fn (Blueprint $blueprint) => $blueprint->renameColumn($from, $to));
                }
            }
        }
    }

    /**
     * @param  array<string, string>  $roles
     */
    private function replaceRoles(array $roles): void
    {
        $departmentMembers = Schema::hasTable('department_user') ? 'department_user' : 'classroom_user';

        foreach ($roles as $from => $to) {
            DB::table('users')->where('role', $from)->update(['role' => $to]);
            DB::table($departmentMembers)->where('role', $from)->update(['role' => $to]);
        }
    }

    /**
     * Notification payloads are JSON, where a slash may be stored escaped.
     *
     * @param  array<string, string>  $paths
     */
    private function replacePaths(array $paths): void
    {
        DB::table('notifications')->orderBy('id')->each(function (object $notification) use ($paths): void {
            $data = json_decode($notification->data, true);

            if (! is_array($data) || ! isset($data['url'])) {
                return;
            }

            foreach ($paths as $from => $to) {
                $data['url'] = preg_replace('~'.preg_quote($from, '~').'(?=/|\?|$)~', $to, $data['url']);
            }

            DB::table('notifications')->where('id', $notification->id)->update(['data' => json_encode($data)]);
        });
    }
};
