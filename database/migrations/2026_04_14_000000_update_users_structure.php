<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('user_accounts')) {
            Schema::create('user_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable()->after('id');
            }

            if (! Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->unique()->after('name');
            }

            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->after('id');
            }

            if (! Schema::hasColumn('users', 'user_account_id')) {
                $table->foreignId('user_account_id')->nullable()->after('username')->constrained('user_accounts')->nullOnDelete();
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }

            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        DB::table('users')
            ->orderBy('id')
            ->get()
            ->each(function ($user): void {
                $updates = [];

                if (empty($user->name)) {
                    $updates['name'] = $user->username ?? 'User '.$user->id;
                }

                if (empty($user->email)) {
                    $base = $user->username ?: 'user_'.$user->id;
                    $updates['email'] = $base.'@example.com';
                }

                if (! empty($updates)) {
                    DB::table('users')->where('id', $user->id)->update($updates);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'user_account_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_account_id');
            });
        }

        $columnsToDrop = [];

        foreach (['name', 'email', 'username', 'role', 'is_active'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                $columnsToDrop[] = $column;
            }
        }

        if (! empty($columnsToDrop)) {
            Schema::table('users', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }

        if (Schema::hasTable('user_accounts')) {
            Schema::drop('user_accounts');
        }
    }
};
