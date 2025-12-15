@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="page-title">📬 Submissions Management</h1>
    </div>
</div>

<div class="card">
    <div class="card-header">
        All Submissions
    </div>
    <div class="card-body">
        @if($submissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Quiz</th>
                            <th>Submitted Date</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $submission)
                        <tr>
                            <td><strong>#{{ $submission->submission_id }}</strong></td>
                            <td>{{ $submission->student->name ?? 'N/A' }}</td>
                            <td>{{ $submission->quiz->title ?? 'N/A' }}</td>
                            <td>{{ $submission->submitted_at->format('M d, Y H:i') }}</td>
                            <td>
                                @if($submission->score)
                                    <span class="badge badge-{{ $submission->score >= 70 ? 'success' : 'warning' }}">
                                        {{ $submission->score }}%
                                    </span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $submission->status === 'graded' ? 'success' : 'warning' }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('submissions.show', $submission->submission_id) }}" class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    @if($submission->status !== 'graded')
                                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#gradeModal-{{ $submission->submission_id }}" title="Grade">
                                        <i class="fas fa-check"></i> Grade
                                    </button>
                                    @endif
                                    <form action="{{ route('submissions.destroy', $submission->submission_id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center">
                No submissions found.
            </div>
        @endif
    </div>
</div>

<!-- Grade Modals -->
@foreach($submissions as $submission)
<div class="modal fade" id="gradeModal-{{ $submission->submission_id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Grade Submission #{{ $submission->submission_id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('submissions.grade', $submission->submission_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-100) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="score" name="score" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="3"></textarea>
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
@endforeach
@endsection
