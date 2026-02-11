<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['new', 'contact', 'excursion', 'meeting', 'contract', 'won', 'lost'])->default('new');
            $table->string('parent_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('child_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('desired_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('desired_group_id')->nullable()->constrained('groups')->nullOnDelete();
            $table->foreignId('assignee_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('refusal_reason_id')->nullable()->constrained('refusal_reasons')->nullOnDelete();
            $table->dateTime('last_activity_at')->nullable();
            $table->dateTime('next_task_at')->nullable();
            $table->string('source')->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('utm_term')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status']);
            $table->index(['assignee_user_id']);
            $table->index(['last_activity_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
