@extends('layouts.app')

@section('title', 'Edit Answer')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="page-title">✏️ Edit Answer</h1>

        <div class="card">
            <div class="card-header">
                Answer Information
            </div>
            <div class="card-body">
                <form action="{{ route('answers.update', $answer->answer_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="question_id" class="form-label">Question</label>
                        <input type="text" class="form-control" value="{{ Str::limit($answer->question->question_text, 50) }}" disabled>
                        <small class="text-muted">Question cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label for="submission_id" class="form-label">Submission</label>
                        <input type="text" class="form-control" value="Submission #{{ $answer->submission_id }}" disabled>
                        <small class="text-muted">Submission cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label for="answer_text" class="form-label">Answer Text</label>
                        <textarea class="form-control @error('answer_text') is-invalid @enderror" id="answer_text" name="answer_text" rows="4">{{ old('answer_text', $answer->answer_text) }}</textarea>
                        @error('answer_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_correct" name="is_correct" value="1" {{ old('is_correct', $answer->is_correct) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_correct">
                                Mark as Correct
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Answer
                        </button>
                        <a href="{{ route('answers.show', $answer->answer_id) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
