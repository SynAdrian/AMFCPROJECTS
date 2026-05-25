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
            // Add unique constraint to username and make it non-nullable
            if (Schema::hasColumn('students', 'username')) {
                $table->unique('username');
                $table->string('username')->nullable(false)->change();
            }
            
            if (Schema::hasColumn('students', 'password')) {
                $table->string('password')->nullable(false)->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'username')) {
                $table->dropUnique('students_username_unique');
                $table->string('username')->nullable()->change();
            }
            
            if (Schema::hasColumn('students', 'password')) {
                $table->string('password')->nullable()->change();
            }
        });
    }
};
