<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SystemAdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AnswerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| All routes below are for your Online Quiz/Test System
| Each resource corresponds to one table in your ERD.
|--------------------------------------------------------------------------
*/

// Home page (optional)
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|------------------------------------
| Student routes (students table)
| URL: /students/...
|------------------------------------
*/
Route::resource('students', StudentController::class);

/*
|------------------------------------
| System Admin routes (system_admins table)
| URL: /admins/...
|------------------------------------
*/
Route::resource('admins', SystemAdminController::class);

/*
|------------------------------------
| Teacher routes (teachers table)
| URL: /teachers/...
|------------------------------------
*/
Route::resource('teachers', TeacherController::class);

/*
|------------------------------------
| Quiz routes (quizzes table)
| URL: /quizzes/...
|------------------------------------
*/
Route::resource('quizzes', QuizController::class);

/*
|------------------------------------
| Question routes (questions table)
| URL: /questions/...
|------------------------------------
*/
Route::resource('questions', QuestionController::class);

/*
|------------------------------------
| Submission routes (submissions table)
| URL: /submissions/...
|------------------------------------
*/
Route::resource('submissions', SubmissionController::class);
Route::post('submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
Route::patch('submissions/{submission}/status', [SubmissionController::class, 'updateStatus'])->name('submissions.update-status');
Route::get('students/{student}/submissions', [SubmissionController::class, 'studentSubmissions'])->name('student.submissions');
Route::get('quizzes/{quiz}/submissions', [SubmissionController::class, 'quizSubmissions'])->name('quiz.submissions');

/*
|------------------------------------
| Answer routes (answers table)
| URL: /answers/...
|------------------------------------
*/
Route::resource('answers', AnswerController::class);