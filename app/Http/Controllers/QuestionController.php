<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of questions for a quiz.
     */
    public function index($quizId = null)
    {
        if ($quizId) {
            $quiz = Quiz::findOrFail($quizId);
            $questions = $quiz->questions()->orderBy('question_order')->get();
        } else {
            $questions = Question::with('quiz')->orderBy('question_order')->get();
        }
        return view('questions.index', ['questions' => $questions]);
    }

    /**
     * Show the form for creating a new question.
     */
    public function create($quizId = null)
    {
        $quiz = $quizId ? Quiz::findOrFail($quizId) : null;
        $quizzes = Quiz::all();
        return view('questions.create', ['quiz' => $quiz, 'quizzes' => $quizzes]);
    }

    /**
     * Store a newly created question in storage.
     */
    public function store(Request $request, $quizId = null)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer',
            'question_order' => 'required|integer|min:1',
            'quiz_id' => 'required|exists:quizzes,quiz_id',
        ]);

        $question = Question::create($validated);
        return redirect()->route('questions.show', $question->question_id)->with('success', 'Question created successfully');
    }

    /**
     * Display the specified question.
     */
    public function show(Question $question)
    {
        $question->load('answers');
        return view('questions.show', ['question' => $question]);
    }

    /**
     * Show the form for editing the specified question.
     */
    public function edit(Question $question)
    {
        return view('questions.edit', ['question' => $question]);
    }

    /**
     * Update the specified question in storage.
     */
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question_text' => 'sometimes|required|string',
            'question_type' => 'sometimes|required|in:multiple_choice,true_false,short_answer',
            'question_order' => 'sometimes|required|integer|min:1',
        ]);

        $question->update($validated);
        return redirect()->route('questions.show', $question->question_id)->with('success', 'Question updated successfully');
    }

    /**
     * Remove the specified question from storage.
     */
    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('questions.index')->with('success', 'Question deleted successfully');
    }
}
