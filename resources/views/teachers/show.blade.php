@extends('layouts.app')

@section('title', 'View Teacher')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">👤 Teacher Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('teachers.edit', $teacher->teacher_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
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
                        <p class="text-muted mb-0">Teacher ID</p>
                        <h5>#{{ $teacher->teacher_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Full Name</p>
                        <h5>{{ $teacher->name }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Email Address</p>
                        <h5>{{ $teacher->email }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Department</p>
                        <h5>{{ $teacher->department }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $teacher->created_at->format('F d, Y H:i') }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Last Updated</p>
                        <h5>{{ $teacher->updated_at->format('F d, Y H:i') }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                Created Quizzes
            </div>
            <div class="card-body">
                @if($teacher->quizzes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Time Limit</th>
                                    <th>Published Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacher->quizzes as $quiz)
                                <tr>
                                    <td>{{ $quiz->title }}</td>
                                    <td>
                                        <span class="badge badge-{{ $quiz->status === 'published' ? 'success' : ($quiz->status === 'draft' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($quiz->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $quiz->time_limit }} minutes</td>
                                    <td>{{ $quiz->published_at?->format('M d, Y') ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No quizzes created yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
