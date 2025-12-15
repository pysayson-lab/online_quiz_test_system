@extends('layouts.app')

@section('title', 'Add Question')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="page-title">➕ Add New Question</h1>

        <div class="card">
            <div class="card-header">
                Question Information
            </div>
            <div class="card-body">
                <form action="{{ route('questions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="quiz_id" class="form-label">Quiz <span class="text-danger">*</span></label>
                        <select class="form-select @error('quiz_id') is-invalid @enderror" id="quiz_id" name="quiz_id" required>
                            <option value="">Select a quiz</option>
                            @foreach($quizzes as $quiz)
                                <option value="{{ $quiz->quiz_id }}" {{ old('quiz_id') == $quiz->quiz_id ? 'selected' : '' }}>
                                    {{ $quiz->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('quiz_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('question_text') is-invalid @enderror" id="question_text" name="question_text" rows="4" required>{{ old('question_text') }}</textarea>
                        @error('question_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="question_type" class="form-label">Question Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('question_type') is-invalid @enderror" id="question_type" name="question_type" required>
                                    <option value="">Select a type</option>
                                    <option value="multiple_choice" {{ old('question_type') === 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                    <option value="true_false" {{ old('question_type') === 'true_false' ? 'selected' : '' }}>True/False</option>
                                    <option value="short_answer" {{ old('question_type') === 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                                </select>
                                @error('question_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="question_order" class="form-label">Question Order <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('question_order') is-invalid @enderror" id="question_order" name="question_order" value="{{ old('question_order', 1) }}" min="1" required>
                                @error('question_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Question
                        </button>
                        <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
