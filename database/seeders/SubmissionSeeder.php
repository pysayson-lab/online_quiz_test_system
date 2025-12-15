<?php

namespace Database\Seeders;

use App\Models\Submission;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    public function run(): void
    {
        Submission::create([
            'student_id' => 1,
            'quiz_id' => 1,
            'submitted_at' => now(),
            'score' => 85,
            'status' => 'submitted',
            'feedback' => 'Good work! Keep practicing.',
            'graded_at' => now(),
        ]);

        Submission::create([
            'student_id' => 2,
            'quiz_id' => 1,
            'submitted_at' => now(),
            'score' => 92,
            'status' => 'submitted',
            'feedback' => 'Excellent performance!',
            'graded_at' => now(),
        ]);

        Submission::create([
            'student_id' => 1,
            'quiz_id' => 2,
            'submitted_at' => now(),
            'score' => null,
            'status' => 'submitted',
            'feedback' => null,
            'graded_at' => null,
        ]);

        Submission::create([
            'student_id' => 3,
            'quiz_id' => 1,
            'submitted_at' => now(),
            'score' => 78,
            'status' => 'submitted',
            'feedback' => 'You need to review the basics.',
            'graded_at' => now(),
        ]);
    }
}
