<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Badge descriptions address the employee formally, like the rest of the interface.
     */
    public function up(): void
    {
        foreach ([
            'first_pass' => 'Úspešne ste absolvovali svoj prvý test.',
            'five_courses' => 'Dokončili ste päť kurzov.',
            'streak_7' => 'Učili ste sa sedem dní po sebe.',
            'first_certificate' => 'Získali ste svoj prvý certifikát.',
        ] as $key => $description) {
            DB::table('badges')->where('key', $key)->update(['description' => $description]);
        }
    }
};
