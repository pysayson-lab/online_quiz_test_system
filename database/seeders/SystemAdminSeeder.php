<?php

namespace Database\Seeders;

use App\Models\SystemAdmin;
use Illuminate\Database\Seeder;

class SystemAdminSeeder extends Seeder
{
    public function run(): void
    {
        SystemAdmin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'Super Admin',
            'last_login' => now(),
        ]);

        SystemAdmin::create([
            'name' => 'Support Admin',
            'email' => 'support@example.com',
            'role' => 'Support',
            'last_login' => now(),
        ]);
    }
}
