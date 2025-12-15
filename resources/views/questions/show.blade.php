@extends('layouts.app')

@section('title', 'View Question')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">❓ Question Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('questions.edit', $question->question_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                Question Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Question ID</p>
                        <h5>#{{ $question->question_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Quiz</p>
                        <h5>{{ $question->quiz->title ?? 'N/A' }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Question Order</p>
                        <h5>{{ $question->question_order }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Question Type</p>
                        <h5>
                            <span class="badge badge-info">
                                {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                            </span>
                        </h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <p class="text-muted mb-0">Question Text</p>
                        <div class="p-3 bg-light rounded">
                            {{ $question->question_text }}
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $question->created_at->format('F d, Y H:i') }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Last Updated</p>
                        <h5>{{ $question->updated_at->format('F d, Y H:i') }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Answers ({{ $question->answers->count() }})
            </div>
            <div class="card-body">
                @if($question->answers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Submission</th>
                                    <th>Answer Text</th>
                                    <th>Correct</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($question->answers as $answer)
                                <tr>
                                    <td>#{{ $answer->answer_id }}</td>
                                    <td>Submission #{{ $answer->submission_id }}</td>
                                    <td>{{ Str::limit($answer->answer_text, 50) ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $answer->is_correct ? 'success' : 'danger' }}">
                                            {{ $answer->is_correct ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No answers submitted for this question yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
