<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Add username and password columns as nullable first
            if (!Schema::hasColumn('students', 'username')) {
                $table->string('username')->nullable()->after('id');
            }
            
            if (!Schema::hasColumn('students', 'password')) {
                $table->string('password')->nullable()->after('username');
            }
            
            // Make fname, mname, lname nullable if they exist
            if (Schema::hasColumn('students', 'fname')) {
                $table->string('fname')->nullable()->change();
            }
            
            if (Schema::hasColumn('students', 'lname')) {
                $table->string('lname')->nullable()->change();
            }
        });

        // Populate empty usernames with unique values based on ID
        \DB::table('students')
            ->whereNull('username')
            ->orWhere('username', '=', '')
            ->get()
            ->each(function ($student) {
                \DB::table('students')
                    ->where('id', $student->id)
                    ->update(['username' => 'student_' . $student->id]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'password')) {
                $table->dropColumn('password');
            }
            
            if (Schema::hasColumn('students', 'username')) {
                $table->dropColumn('username');
            }
        });
    }
};
