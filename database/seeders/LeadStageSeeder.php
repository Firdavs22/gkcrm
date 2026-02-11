<?php

namespace Database\Seeders;

use App\Models\LeadStage;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultStages = [
            ['slug' => 'new', 'name' => 'Новый лид', 'color' => '#64748b', 'bg_color' => '#f1f5f9', 'sort_order' => 1],
            ['slug' => 'contact', 'name' => 'Общение', 'color' => '#3b82f6', 'bg_color' => '#dbeafe', 'sort_order' => 2],
            ['slug' => 'excursion', 'name' => 'Экскурсия', 'color' => '#f59e0b', 'bg_color' => '#fef3c7', 'sort_order' => 3],
            ['slug' => 'meeting', 'name' => 'Встреча', 'color' => '#f97316', 'bg_color' => '#ffedd5', 'sort_order' => 4],
            ['slug' => 'contract', 'name' => 'Договор', 'color' => '#22c55e', 'bg_color' => '#dcfce7', 'sort_order' => 5],
            ['slug' => 'later', 'name' => 'Связаться позже', 'color' => '#64748b', 'bg_color' => '#f1f5f9', 'sort_order' => 6],
            ['slug' => 'lost', 'name' => 'Отказ', 'color' => '#ef4444', 'bg_color' => '#fee2e2', 'sort_order' => 7],
        ];

        // Get first organization or create one
        $organization = Organization::first();

        if (!$organization) {
            $this->command->warn('No organization found. Skipping lead stages seeding.');
            return;
        }

        foreach ($defaultStages as $stage) {
            LeadStage::updateOrCreate(
                ['slug' => $stage['slug'], 'organization_id' => $organization->id],
                array_merge($stage, ['organization_id' => $organization->id, 'is_active' => true])
            );
        }

        $this->command->info('Lead stages seeded successfully!');
    }
}
