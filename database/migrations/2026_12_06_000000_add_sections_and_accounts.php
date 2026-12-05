<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        // One account per section (admins have no section).
        Schema::table('users', function (Blueprint $t) {
            $t->string('section')->nullable()->unique();
        });

        // Register every section already in the schedule.
        foreach (DB::table('schedule_entries')->distinct()->pluck('section') as $name) {
            DB::table('sections')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('section'));
        Schema::dropIfExists('sections');
    }
};
