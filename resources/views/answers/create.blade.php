@extends('layouts.app')

@section('title', 'Create Answer')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="page-title">➕ Add Answer</h1>

        <div class="card">
            <div class="card-header">
                Answer Information
            </div>
            <div class="card-body">
                <form action="{{ route('answers.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="question_id" class="form-label">Question <span class="text-danger">*</span></label>
                        <select class="form-select @error('question_id') is-invalid @enderror" id="question_id" name="question_id" required>
                            <option value="">Select a question</option>
                            @foreach($questions as $question)
                                <option value="{{ $question->question_id }}" {{ old('question_id') == $question->question_id ? 'selected' : '' }}>
                                    {{ Str::limit($question->question_text, 50) }}
                                </option>
                            @endforeach
                        </select>
                        @error('question_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="submission_id" class="form-label">Submission <span class="text-danger">*</span></label>
                        <select class="form-select @error('submission_id') is-invalid @enderror" id="submission_id" name="submission_id" required>
                            <option value="">Select a submission</option>
                            @foreach($submissions as $submission)
                                <option value="{{ $submission->submission_id }}" {{ old('submission_id') == $submission->submission_id ? 'selected' : '' }}>
                                    Submission #{{ $submission->submission_id }} ({{ $submission->student->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('submission_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="answer_text" class="form-label">Answer Text</label>
                        <textarea class="form-control @error('answer_text') is-invalid @enderror" id="answer_text" name="answer_text" rows="4">{{ old('answer_text') }}</textarea>
                        @error('answer_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_correct" name="is_correct" value="1" {{ old('is_correct') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_correct">
                                Mark as Correct
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Answer
                        </button>
                        <a href="/submissions" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
