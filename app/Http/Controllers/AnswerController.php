<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    /**
     * Get all answers for a submission.
     */
    public function submissionAnswers($submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $answers = $submission->answers()->with('question')->get();
        return view('answers.index', ['answers' => $answers]);
    }

    /**
     * Store a newly created answer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,question_id',
            'submission_id' => 'required|exists:submissions,submission_id',
            'answer_text' => 'nullable|string',
            'is_correct' => 'required|boolean',
        ]);

        $answer = Answer::create($validated);
        return redirect()->route('answers.show', $answer->answer_id)->with('success', 'Answer created successfully');
    }

    /**
     * Display the specified answer.
     */
    public function show(Answer $answer)
    {
        $answer->load('question', 'submission');
        return view('answers.show', ['answer' => $answer]);
    }

    /**
     * Update the specified answer in storage.
     */
    public function update(Request $request, Answer $answer)
    {
        $validated = $request->validate([
            'answer_text' => 'nullable|string',
            'is_correct' => 'required|boolean',
        ]);

        $answer->update($validated);
        return redirect()->route('answers.show', $answer->answer_id)->with('success', 'Answer updated successfully');
    }

    /**
     * Remove the specified answer from storage.
     */
    public function destroy(Answer $answer)
    {
        $answer->delete();
        return redirect()->route('submissions.show', $answer->submission_id)->with('success', 'Answer deleted successfully');
    }

    /**
     * Bulk store answers for a submission.
     */
    public function storeMultiple(Request $request)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,question_id',
            'answers.*.submission_id' => 'required|exists:submissions,submission_id',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.is_correct' => 'required|boolean',
        ]);

        $answers = [];
        foreach ($validated['answers'] as $answerData) {
            $answers[] = Answer::create($answerData);
        }

        $submission = Submission::findOrFail($validated['answers'][0]['submission_id']);
        return redirect()->route('submissions.show', $submission->submission_id)->with('success', 'Answers created successfully');
    }
}
