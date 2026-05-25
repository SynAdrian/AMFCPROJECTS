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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'email')) {
                // Try dropping the common unique index name before dropping the column.
                try {
                    $table->dropUnique('users_email_unique');
                } catch (\Throwable $e) {
                    // Index may not exist in some environments.
                }

                $table->dropColumn('email');
            }
        });

        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'user_account_id')) {
                $table->foreignId('user_account_id')
                    ->nullable()
                    ->after('degree_id')
                    ->constrained('user_accounts')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'user_account_id')) {
                $table->dropConstrainedForeignId('user_account_id');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->unique()->after('name');
            }
        });
    }
};
