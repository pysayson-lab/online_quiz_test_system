<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::create([
            'name' => 'Prof. John Smith',
            'email' => 'john@example.com',
            'department' => 'Information Technology',
        ]);

        Teacher::create([
            'name' => 'Prof. Sarah Johnson',
            'email' => 'sarah@example.com',
            'department' => 'Computer Science',
        ]);

        Teacher::create([
            'name' => 'Prof. Michael Brown',
            'email' => 'michael@example.com',
            'department' => 'Engineering',
        ]);
    }
}
