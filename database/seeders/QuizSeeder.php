<?php

namespace Database\Seeders;

use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Quiz::create([
            'teacher_id' => 1,
            'title' => 'PHP Basics Quiz',
            'description' => 'Test your knowledge of PHP fundamentals',
            'time_limit' => 30,
            'availability_start' => now(),
            'availability_end' => now()->addDays(7),
            'status' => 'published',
        ]);

        Quiz::create([
            'teacher_id' => 2,
            'title' => 'Database Design',
            'description' => 'Quiz on SQL and database design principles',
            'time_limit' => 45,
            'availability_start' => now(),
            'availability_end' => now()->addDays(7),
            'status' => 'published',
        ]);

        Quiz::create([
            'teacher_id' => 3,
            'title' => 'Web Development',
            'description' => 'HTML, CSS, and JavaScript fundamentals',
            'time_limit' => 60,
            'availability_start' => now(),
            'availability_end' => now()->addDays(7),
            'status' => 'draft',
        ]);
    }
}
