<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('student'); // student | faculty | admin
        });

        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->boolean('restricted')->default(false);
            $t->string('restriction_note')->nullable();
            $t->timestamps();
        });

        // Permanent weekly semester schedule. day: 1=Mon ... 6=Sat. Times are minutes since midnight.
        Schema::create('schedule_entries', function (Blueprint $t) {
            $t->id();
            $t->string('section');
            $t->string('subject_code');
            $t->foreignId('room_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('day');
            $t->unsignedSmallInteger('start_min');
            $t->unsignedSmallInteger('end_min');
            $t->timestamps();
            $t->index(['day', 'room_id']);
        });

        // Temporary override: a class meeting cancelled on one specific date only.
        Schema::create('cancellations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('schedule_entry_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->string('reason')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->unique(['schedule_entry_id', 'date']);
        });

        // Classroom borrowing requests.
        Schema::create('room_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('room_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('section');
            $t->date('date');
            $t->unsignedSmallInteger('start_min');
            $t->unsignedSmallInteger('end_min');
            $t->string('purpose');
            $t->string('status')->default('pending'); // pending | approved | rejected
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['room_id', 'date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_requests');
        Schema::dropIfExists('cancellations');
        Schema::dropIfExists('schedule_entries');
        Schema::dropIfExists('rooms');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
