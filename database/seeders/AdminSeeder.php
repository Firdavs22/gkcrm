<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Organization;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create default organization
        $org = Organization::firstOrCreate(
            ['name' => 'GloboKids Main'],
            ['settings' => ['currency' => 'RUB']]
        );

        User::updateOrCreate(
            ['email' => 'admin@globokids.ru'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'organization_id' => $org->id,
            ]
        );
    }
}
