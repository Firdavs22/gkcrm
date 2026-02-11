<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // Add child birthdate if not exists
            if (!Schema::hasColumn('leads', 'child_birthdate')) {
                $table->date('child_birthdate')->nullable()->after('child_name');
            }
            // Add child name if not exists
            if (!Schema::hasColumn('leads', 'child_name')) {
                $table->string('child_name')->nullable()->after('email');
            }
            // Add passport data fields for enrollment
            if (!Schema::hasColumn('leads', 'parent_passport')) {
                $table->text('parent_passport')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('leads', 'child_birth_certificate')) {
                $table->string('child_birth_certificate')->nullable()->after('parent_passport');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['child_birthdate', 'parent_passport', 'child_birth_certificate']);
        });
    }
};
