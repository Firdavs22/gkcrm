<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // SQLite doesn't support modifying enum columns directly
        // We need to recreate the table structure

        // For SQLite, we'll drop the constraint by recreating the column as a regular string
        Schema::table('lead_activities', function (Blueprint $table) {
            // Add description column if not exists
            if (!Schema::hasColumn('lead_activities', 'description')) {
                $table->text('description')->nullable()->after('type');
            }
        });

        // Since SQLite has a CHECK constraint on enum, we need to recreate the table
        // But that's complex. Instead, let's just update to string type

        // Create a backup column, copy data, drop old, rename
        DB::statement('PRAGMA foreign_keys=OFF');

        // Create new table
        DB::statement('CREATE TABLE lead_activities_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lead_id INTEGER NOT NULL,
            user_id INTEGER,
            type TEXT NOT NULL,
            description TEXT,
            payload TEXT,
            created_at TEXT,
            updated_at TEXT,
            FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )');

        // Copy data
        DB::statement('INSERT INTO lead_activities_new (id, lead_id, user_id, type, payload, created_at, updated_at)
            SELECT id, lead_id, user_id, type, payload, created_at, updated_at FROM lead_activities');

        // Drop old table
        DB::statement('DROP TABLE lead_activities');

        // Rename new table
        DB::statement('ALTER TABLE lead_activities_new RENAME TO lead_activities');

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        // No rollback needed
    }
};
