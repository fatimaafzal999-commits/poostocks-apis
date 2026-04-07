<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Create the admin role
        Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'System Administrator',
        ]);

        // Create the user role
        Role::create([
            'name' => 'user',
            'display_name' => 'User',
            'description' => 'Regular User',
        ]);

        // You can add more roles if needed

        // Output a message
        $this->command->info('Roles created successfully.');
    }
}
