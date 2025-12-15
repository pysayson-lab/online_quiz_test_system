@extends('layouts.app')

@section('title', 'View Quiz')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">📋 Quiz Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('quizzes.edit', $quiz->quiz_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                Basic Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Quiz ID</p>
                        <h5>#{{ $quiz->quiz_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Title</p>
                        <h5>{{ $quiz->title }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Teacher</p>
                        <h5>{{ $quiz->teacher->name ?? 'N/A' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Department</p>
                        <h5>{{ $quiz->teacher->department ?? 'N/A' }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Time Limit</p>
                        <h5>{{ $quiz->time_limit }} minutes</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Status</p>
                        <h5>
                            <span class="badge badge-{{ $quiz->status === 'published' ? 'success' : ($quiz->status === 'draft' ? 'warning' : 'danger') }}">
                                {{ ucfirst($quiz->status) }}
                            </span>
                        </h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <p class="text-muted mb-0">Description</p>
                        <p>{{ $quiz->description ?? 'No description' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Available From</p>
                        <h5>{{ $quiz->availability_start?->format('F d, Y H:i') ?? 'No start date' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Available Until</p>
                        <h5>{{ $quiz->availability_end?->format('F d, Y H:i') ?? 'No end date' }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $quiz->created_at?->format('F d, Y H:i') }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Published At</p>
                        <h5>{{ $quiz->published_at?->format('F d, Y H:i') ?? 'Not published' }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Questions ({{ $quiz->questions->count() }})
                    </div>
                    <div class="card-body">
                        @if($quiz->questions->count() > 0)
                            <ol>
                                @foreach($quiz->questions->sortBy('question_order') as $question)
                                <li class="mb-2">
                                    {{ Str::limit($question->question_text, 50) }}
                                    <br>
                                    <small class="text-muted">Type: {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}</small>
                                </li>
                                @endforeach
                            </ol>
                            <a href="/questions?quiz_id={{ $quiz->quiz_id }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add Question
                            </a>
                        @else
                            <p class="text-muted">No questions added yet.</p>
                            <a href="/questions?quiz_id={{ $quiz->quiz_id }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add Questions
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Submissions ({{ $quiz->submissions->count() }})
                    </div>
                    <div class="card-body">
                        @if($quiz->submissions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Score</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quiz->submissions->take(5) as $submission)
                                        <tr>
                                            <td>{{ $submission->student->name ?? 'N/A' }}</td>
                                            <td>{{ $submission->score ? $submission->score . '%' : '-' }}</td>
                                            <td>
                                                <span class="badge badge-{{ $submission->status === 'graded' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($submission->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($quiz->submissions->count() > 5)
                                <a href="/submissions?quiz_id={{ $quiz->quiz_id }}" class="btn btn-sm btn-primary">
                                    View All Submissions
                                </a>
                            @endif
                        @else
                            <p class="text-muted">No submissions yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
