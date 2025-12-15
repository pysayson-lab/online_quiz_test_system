@extends('layouts.app')

@section('title', 'Edit Submission')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="page-title">✏️ Edit Submission</h1>

        <div class="card">
            <div class="card-header">
                Submission Information
            </div>
            <div class="card-body">
                <form action="{{ route('submissions.update', $submission->submission_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student</label>
                        <input type="text" class="form-control" value="{{ $submission->student->name }}" disabled>
                        <small class="text-muted">Student cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label for="quiz_id" class="form-label">Quiz</label>
                        <input type="text" class="form-control" value="{{ $submission->quiz->title }}" disabled>
                        <small class="text-muted">Quiz cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="pending" {{ old('status', $submission->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="submitted" {{ old('status', $submission->status) === 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="graded" {{ old('status', $submission->status) === 'graded' ? 'selected' : '' }}>Graded</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Submission
                        </button>
                        <a href="{{ route('submissions.show', $submission->submission_id) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
