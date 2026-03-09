<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('contact_id')->nullable()->after('organization_id')->constrained()->nullOnDelete();
        });

        Schema::table('children', function (Blueprint $table) {
            $table->foreignId('contact_id')->nullable()->after('organization_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('contact_id');
        });

        Schema::table('children', function (Blueprint $table) {
            $table->dropConstrainedForeignId('contact_id');
        });
    }
};
