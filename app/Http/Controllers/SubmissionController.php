<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Student;
use App\Models\Quiz;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Display a listing of all submissions.
     */
    public function index()
    {
        $submissions = Submission::with('student', 'quiz')->get();
        return view('submissions.index', ['submissions' => $submissions]);
    }

    /**
     * Get submissions for a specific student.
     */
    public function studentSubmissions($studentId)
    {
        $student = Student::findOrFail($studentId, 'studentID');
        $submissions = $student->submissions()->with('quiz')->get();
        return view('submissions.index', ['submissions' => $submissions]);
    }

    /**
     * Get submissions for a specific quiz.
     */
    public function quizSubmissions($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $submissions = $quiz->submissions()->with('student')->get();
        return view('submissions.index', ['submissions' => $submissions]);
    }

    /**
     * Store a newly created submission in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,studentID',
            'quiz_id' => 'required|exists:quizzes,quiz_id',
            'status' => 'required|in:pending,graded,submitted',
        ]);

        $submission = Submission::create($validated);
        return redirect()->route('submissions.show', $submission->submission_id)->with('success', 'Submission created successfully');
    }

    /**
     * Display the specified submission.
     */
    public function show(Submission $submission)
    {
        $submission->load('student', 'quiz', 'answers');
        return view('submissions.show', ['submission' => $submission]);
    }

    /**
     * Grade a submission.
     */
    public function grade(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return redirect()->route('submissions.show', $submission->submission_id)->with('success', 'Submission graded successfully');
    }

    /**
     * Update the status of a submission.
     */
    public function updateStatus(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,submitted,graded',
        ]);

        $submission->update($validated);
        return redirect()->route('submissions.show', $submission->submission_id)->with('success', 'Submission status updated successfully');
    }

    /**
     * Remove the specified submission from storage.
     */
    public function destroy(Submission $submission)
    {
        $submission->delete();
        return redirect()->route('submissions.index')->with('success', 'Submission deleted successfully');
    }
}
