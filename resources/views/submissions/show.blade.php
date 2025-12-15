@extends('layouts.app')

@section('title', 'View Submission')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">📋 Submission Details</h1>
            <div class="btn-group" role="group">
                @if($submission->status !== 'graded')
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#gradeModal">
                    <i class="fas fa-check"></i> Grade
                </button>
                @endif
                <a href="{{ route('submissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        Submission Information
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="text-muted mb-0">Submission ID</p>
                            <h5>#{{ $submission->submission_id }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Student</p>
                            <h5>{{ $submission->student->name ?? 'N/A' }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Quiz</p>
                            <h5>{{ $submission->quiz->title ?? 'N/A' }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Submitted Date</p>
                            <h5>{{ $submission->submitted_at->format('F d, Y H:i') }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Status</p>
                            <h5>
                                <span class="badge badge-{{ $submission->status === 'graded' ? 'success' : 'warning' }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        Grading Information
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="text-muted mb-0">Score</p>
                            <h5>
                                @if($submission->score)
                                    <span class="badge badge-{{ $submission->score >= 70 ? 'success' : 'warning' }}">
                                        {{ $submission->score }}%
                                    </span>
                                @else
                                    <span class="badge badge-secondary">Not Graded</span>
                                @endif
                            </h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Graded Date</p>
                            <h5>{{ $submission->graded_at?->format('F d, Y H:i') ?? 'Not graded' }}</h5>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-0">Feedback</p>
                            <div class="p-3 bg-light rounded">
                                {{ $submission->feedback ?? 'No feedback' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Student Answers ({{ $submission->answers->count() }})
            </div>
            <div class="card-body">
                @if($submission->answers->count() > 0)
                    @php
                        $answers = $submission->answers->groupBy('question_id');
                    @endphp
                    @foreach($answers as $questionId => $answerList)
                        @php
                            $question = \App\Models\Question::find($questionId);
                        @endphp
                        <div class="mb-4">
                            <h6 class="mb-2">
                                <strong>Question {{ $question->question_order }}:</strong> {{ $question->question_text }}
                            </h6>
                            <p class="text-muted mb-2">Type: {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}</p>
                            <div class="ps-4">
                                @foreach($answerList as $answer)
                                <div class="mb-2">
                                    <p class="mb-1">
                                        Answer: <strong>{{ $answer->answer_text ?? '(No text provided)' }}</strong>
                                        <span class="badge badge-{{ $answer->is_correct ? 'success' : 'danger' }}">
                                            {{ $answer->is_correct ? 'Correct' : 'Incorrect' }}
                                        </span>
                                    </p>
                                </div>
                                @endforeach
                            </div>
                            <hr>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No answers submitted.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Grade Modal -->
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Grade Submission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('submissions.grade', $submission->submission_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-100) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="score" name="score" value="{{ $submission->score }}" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="3">{{ $submission->feedback }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Grade</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
