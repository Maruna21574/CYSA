<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The platform serves companies only: the organization type, the grade level and the school
 * year disappear. Existing records are kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        // The same name may exist in several school years; make the names unique first.
        DB::table('classrooms')->orderBy('id')->get(['id', 'school_id', 'name'])
            ->groupBy(fn (object $row): string => $row->school_id.'|'.mb_strtolower($row->name))
            ->each(function ($rows): void {
                foreach ($rows->slice(1) as $row) {
                    DB::table('classrooms')->where('id', $row->id)
                        ->update(['name' => mb_substr($row->name, 0, 38).' ('.$row->id.')']);
                }
            });

        // The new index goes first: MySQL needs one for the foreign key at all times.
        Schema::table('classrooms', function (Blueprint $table) {
            $table->unique(['school_id', 'name']);
        });
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropUnique(['school_id', 'name', 'school_year']);
        });
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropColumn(['grade_level', 'school_year']);
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropIndex(['type']);
        });
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('type', 16)->default('company')->index();
        });

        Schema::table('classrooms', function (Blueprint $table) {
            $table->unsignedTinyInteger('grade_level')->nullable();
            $table->string('school_year', 9)->default('');
        });
        Schema::table('classrooms', function (Blueprint $table) {
            $table->unique(['school_id', 'name', 'school_year']);
        });
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropUnique(['school_id', 'name']);
        });
    }
};
