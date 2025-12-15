@extends('layouts.app')

@section('title', 'Create Submission')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="page-title">➕ Create New Submission</h1>

        <div class="card">
            <div class="card-header">
                Submission Information
            </div>
            <div class="card-body">
                <form action="{{ route('submissions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
                        <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                            <option value="">Select a student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->studentID }}" {{ old('student_id') == $student->studentID ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->student_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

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
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="submitted" {{ old('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Submission
                        </button>
                        <a href="{{ route('submissions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
