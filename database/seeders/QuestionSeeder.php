<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Questions for Quiz 1 (PHP Basics)
        Question::create([
            'quiz_id' => 1,
            'question_text' => 'What does PHP stand for?',
            'question_type' => 'multiple_choice',
            'question_order' => 1,
        ]);

        Question::create([
            'quiz_id' => 1,
            'question_text' => 'PHP is a server-side language.',
            'question_type' => 'true_false',
            'question_order' => 2,
        ]);

        Question::create([
            'quiz_id' => 1,
            'question_text' => 'What is the correct syntax to echo a variable in PHP?',
            'question_type' => 'short_answer',
            'question_order' => 3,
        ]);

        // Questions for Quiz 2 (Database Design)
        Question::create([
            'quiz_id' => 2,
            'question_text' => 'What is the primary key in a table?',
            'question_type' => 'multiple_choice',
            'question_order' => 1,
        ]);

        Question::create([
            'quiz_id' => 2,
            'question_text' => 'Foreign keys are used to establish relationships between tables.',
            'question_type' => 'true_false',
            'question_order' => 2,
        ]);

        // Questions for Quiz 3 (Web Development)
        Question::create([
            'quiz_id' => 3,
            'question_text' => 'What is HTML used for?',
            'question_type' => 'multiple_choice',
            'question_order' => 1,
        ]);

        Question::create([
            'quiz_id' => 3,
            'question_text' => 'CSS is used for styling web pages.',
            'question_type' => 'true_false',
            'question_order' => 2,
        ]);
    }
}
