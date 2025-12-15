<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Teacher;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of all quizzes.
     */
    public function index()
    {
        $quizzes = Quiz::with('teacher')->get();
        return view('quizzes.index', ['quizzes' => $quizzes]);
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create()
    {
        $teachers = Teacher::all();
        return view('quizzes.create', ['teachers' => $teachers]);
    }

    /**
     * Store a newly created quiz in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,teacher_id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'required|integer|min:1',
            'availability_start' => 'nullable|date_format:Y-m-d\TH:i',
            'availability_end' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'required|in:draft,published,closed',
        ]);

        $quiz = Quiz::create($validated);
        return redirect()->route('quizzes.show', $quiz->quiz_id)->with('success', 'Quiz created successfully');
    }

    /**
     * Display the specified quiz.
     */
    public function show(Quiz $quiz)
    {
        $quiz->load('teacher', 'questions', 'submissions');
        return view('quizzes.show', ['quiz' => $quiz]);
    }

    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $teachers = Teacher::all();
        return view('quizzes.edit', ['quiz' => $quiz, 'teachers' => $teachers]);
    }

    /**
     * Update the specified quiz in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'teacher_id' => 'sometimes|required|exists:teachers,teacher_id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'sometimes|required|integer|min:1',
            'availability_start' => 'nullable|date_format:Y-m-d\TH:i',
            'availability_end' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'sometimes|required|in:draft,published,closed',
        ]);

        $quiz->update($validated);
        return redirect()->route('quizzes.show', $quiz->quiz_id)->with('success', 'Quiz updated successfully');
    }

    /**
     * Remove the specified quiz from storage.
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted successfully');
    }

    /**
     * Publish a quiz.
     */
    public function publish(Quiz $quiz)
    {
        $quiz->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
        return redirect()->route('quizzes.show', $quiz->quiz_id)->with('success', 'Quiz published successfully');
    }
}
