@extends('layouts.app')

@section('title', 'System Admins')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="page-title">🛡️ System Admins Management</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('admins.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Admin
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        System Admins List
    </div>
    <div class="card-body">
        @if($admins->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr>
                            <td><strong>#{{ $admin->admin_id }}</strong></td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                <span class="badge badge-info">{{ ucfirst($admin->role) }}</span>
                            </td>
                            <td>{{ is_string($admin->last_login) ? \Carbon\Carbon::parse($admin->last_login)->format('M d, Y H:i') : ($admin->last_login?->format('M d, Y H:i') ?? 'Never') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admins.show', $admin->admin_id) }}" class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('admins.edit', $admin->admin_id) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admins.destroy', $admin->admin_id) }}" method="POST" style="display: inline;">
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
                No admins found. <a href="{{ route('admins.create') }}">Create one now</a>
            </div>
        @endif
    </div>
</div>
@endsection
