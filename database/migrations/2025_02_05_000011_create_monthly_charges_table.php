<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('monthly_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('billing_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained()->cascadeOnDelete();
            $table->decimal('base_amount', 10, 2);
            $table->decimal('adjustments', 10, 2)->default(0);
            $table->decimal('final_amount', 10, 2);
            $table->json('calc_meta')->nullable();
            $table->dateTime('exported_at')->nullable();
            $table->timestamps();

            $table->unique(['billing_period_id', 'child_id', 'group_id'], 'unique_charge_per_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_charges');
    }
};
