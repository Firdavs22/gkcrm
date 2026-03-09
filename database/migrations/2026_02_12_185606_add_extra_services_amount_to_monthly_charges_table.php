<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('monthly_charges', function (Blueprint $table) {
            $table->decimal('extra_services_amount', 10, 2)->default(0)->after('amount');
            $table->text('description')->nullable()->after('extra_services_amount');
        });
    }

    public function down(): void
    {
        Schema::table('monthly_charges', function (Blueprint $table) {
            $table->dropColumn(['extra_services_amount', 'description']);
        });
    }
};
