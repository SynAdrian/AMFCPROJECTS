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
            if (! Schema::hasColumn('students', 'degree_id')) {
                $table->foreignId('degree_id')
                    ->nullable()
                    ->after('description')
                    ->constrained('degrees');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'degree_id')) {
                $table->dropForeign(['degree_id']);
                $table->dropColumn('degree_id');
            }
        });
    }
};
