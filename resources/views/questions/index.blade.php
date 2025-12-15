@extends('layouts.app')

@section('title', 'Questions')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="page-title">❓ Questions Management</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('questions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Question
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Questions List
    </div>
    <div class="card-body">
        @if($questions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Question Text</th>
                            <th>Quiz</th>
                            <th>Type</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questions as $question)
                        <tr>
                            <td><strong>#{{ $question->question_id }}</strong></td>
                            <td>{{ Str::limit($question->question_text, 50) }}</td>
                            <td>{{ $question->quiz->title ?? 'N/A' }}</td>
                            <td>
                                <span class="badge badge-info">
                                    {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                </span>
                            </td>
                            <td>{{ $question->question_order }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('questions.show', $question->question_id) }}" class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('questions.edit', $question->question_id) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('questions.destroy', $question->question_id) }}" method="POST" style="display: inline;">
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
                No questions found. <a href="{{ route('questions.create') }}">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
