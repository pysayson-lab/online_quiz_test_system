<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'student_number' => 'STU001',
            'enrolled_date' => now(),
        ]);

        Student::create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'student_number' => 'STU002',
            'enrolled_date' => now(),
        ]);

        Student::create([
            'name' => 'Jose Rizal',
            'email' => 'jose@example.com',
            'student_number' => 'STU003',
            'enrolled_date' => now(),
        ]);
    }
}
