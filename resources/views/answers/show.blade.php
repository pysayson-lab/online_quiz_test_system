@extends('layouts.app')

@section('title', 'View Answer')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">📝 Answer Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('answers.edit', $answer->answer_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('submissions.show', $answer->submission_id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Answer Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Answer ID</p>
                        <h5>#{{ $answer->answer_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Correct</p>
                        <h5>
                            <span class="badge badge-{{ $answer->is_correct ? 'success' : 'danger' }}">
                                {{ $answer->is_correct ? 'Yes' : 'No' }}
                            </span>
                        </h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <p class="text-muted mb-0">Question</p>
                        <div class="p-3 bg-light rounded mb-3">
                            {{ $answer->question->question_text }}
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <p class="text-muted mb-0">Student Answer</p>
                        <div class="p-3 bg-light rounded">
                            {{ $answer->answer_text ?? '(No text provided)' }}
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Submission ID</p>
                        <h5>#{{ $answer->submission_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $answer->created_at->format('F d, Y H:i') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
