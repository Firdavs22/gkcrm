<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // For SQLite, we need to recreate the table
        // First, update any null values to empty strings
        DB::table('children')->whereNull('last_name')->update(['last_name' => '']);

        // SQLite doesn't support modifying columns directly
        // We'll use a workaround - in SQLite, this will work with schema changes
        Schema::table('children', function (Blueprint $table) {
            $table->string('last_name')->nullable()->default('')->change();
        });
    }

    public function down(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->string('last_name')->nullable(false)->change();
        });
    }
};
