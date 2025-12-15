@extends('layouts.app')

@section('title', 'Quizzes')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="page-title">📝 Quizzes Management</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('quizzes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Quiz
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Quizzes List
    </div>
    <div class="card-body">
        @if($quizzes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Teacher</th>
                            <th>Time Limit</th>
                            <th>Status</th>
                            <th>Questions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quizzes as $quiz)
                        <tr>
                            <td><strong>#{{ $quiz->quiz_id }}</strong></td>
                            <td>{{ $quiz->title }}</td>
                            <td>{{ $quiz->teacher->name ?? 'N/A' }}</td>
                            <td>{{ $quiz->time_limit }} min</td>
                            <td>
                                <span class="badge badge-{{ $quiz->status === 'published' ? 'success' : ($quiz->status === 'draft' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($quiz->status) }}
                                </span>
                            </td>
                            <td>{{ $quiz->questions->count() }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('quizzes.show', $quiz->quiz_id) }}" class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('quizzes.edit', $quiz->quiz_id) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('quizzes.destroy', $quiz->quiz_id) }}" method="POST" style="display: inline;">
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
                No quizzes found. <a href="{{ route('quizzes.create') }}">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
