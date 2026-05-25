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
        // Add user_id column to students table if it doesn't exist
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('degree_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        // Drop user_account_id from students if it exists
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'user_account_id')) {
                $table->dropConstrainedForeignId('user_account_id');
            }
        });

        // Remove user_account_id from users table if it exists
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'user_account_id')) {
                $table->dropConstrainedForeignId('user_account_id');
            }
        });

        // Drop user_accounts table if it exists
        if (Schema::hasTable('user_accounts')) {
            Schema::dropIfExists('user_accounts');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not reversible as it removes a table
        // In production, you would need to recreate user_accounts if reverting
    }
};
