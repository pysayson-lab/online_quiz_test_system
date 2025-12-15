<?php

namespace Database\Seeders;

use App\Models\Answer;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    public function run(): void
    {
        // Answers for Submission 1
        Answer::create([
            'question_id' => 1,
            'submission_id' => 1,
            'answer_text' => 'PHP: Hypertext Preprocessor',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 2,
            'submission_id' => 1,
            'answer_text' => 'Yes',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 3,
            'submission_id' => 1,
            'answer_text' => 'echo $variable;',
            'is_correct' => true,
        ]);

        // Answers for Submission 2
        Answer::create([
            'question_id' => 1,
            'submission_id' => 2,
            'answer_text' => 'PHP: Hypertext Preprocessor',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 2,
            'submission_id' => 2,
            'answer_text' => 'True',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 3,
            'submission_id' => 2,
            'answer_text' => 'echo $var',
            'is_correct' => true,
        ]);

        // Answers for Submission 3
        Answer::create([
            'question_id' => 4,
            'submission_id' => 3,
            'answer_text' => 'A unique identifier for each row',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 5,
            'submission_id' => 3,
            'answer_text' => 'True',
            'is_correct' => true,
        ]);

        // Answers for Submission 4
        Answer::create([
            'question_id' => 1,
            'submission_id' => 4,
            'answer_text' => 'PHP is a Programming Language',
            'is_correct' => false,
        ]);

        Answer::create([
            'question_id' => 2,
            'submission_id' => 4,
            'answer_text' => 'False',
            'is_correct' => false,
        ]);

        Answer::create([
            'question_id' => 3,
            'submission_id' => 4,
            'answer_text' => 'print $var;',
            'is_correct' => false,
        ]);
    }
}
