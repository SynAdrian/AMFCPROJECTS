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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable()->after('id');
            }

            if (! Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->unique()->after('name');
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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'email')) {
                $table->dropUnique(['email']);
            }
        });

        $columnsToDrop = [];

        foreach (['name', 'email'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                $columnsToDrop[] = $column;
            }
        }

        if (! empty($columnsToDrop)) {
            Schema::table('users', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
