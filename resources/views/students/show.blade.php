@extends('layouts.app')

@section('title', 'View Student')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">👤 Student Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('students.edit', $student->studentID) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Basic Information
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Student ID</p>
                        <h5>#{{ $student->studentID }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Full Name</p>
                        <h5>{{ $student->name }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Email Address</p>
                        <h5>{{ $student->email }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Student Number</p>
                        <h5>{{ $student->student_number }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Enrollment Date</p>
                        <h5>{{ $student->enrolled_date?->format('F d, Y') ?? 'Not Set' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $student->created_at?->format('F d, Y H:i') ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                Quiz Submissions
            </div>
            <div class="card-body">
                @if($student->submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Quiz</th>
                                    <th>Submitted Date</th>
                                    <th>Score</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($student->submissions as $submission)
                                <tr>
                                    <td>{{ $submission->quiz->title ?? 'N/A' }}</td>
                                    <td>{{ $submission->submitted_at->format('M d, Y H:i') }}</td>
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
                @else
                    <p class="text-muted">No submissions yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
