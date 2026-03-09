<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lead_activities', function (Blueprint $table) {
            $table->string('entry_id')->nullable()->after('payload');
            $table->string('recording_id')->nullable()->after('entry_id');
            $table->integer('call_duration')->nullable()->after('recording_id');
            $table->tinyInteger('call_direction')->nullable()->after('call_duration'); // 1=incoming, 2=outgoing
            $table->string('caller_number')->nullable()->after('call_direction');
            $table->string('called_number')->nullable()->after('caller_number');
        });
    }

    public function down(): void
    {
        Schema::table('lead_activities', function (Blueprint $table) {
            $table->dropColumn([
                'entry_id',
                'recording_id',
                'call_duration',
                'call_direction',
                'caller_number',
                'called_number',
            ]);
        });
    }
};
