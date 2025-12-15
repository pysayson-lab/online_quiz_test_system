@extends('layouts.app')

@section('title', 'View Admin')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">👤 Admin Details</h1>
            <div class="btn-group" role="group">
                <a href="{{ route('admins.edit', $admin->admin_id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admins.index') }}" class="btn btn-secondary">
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
                        <p class="text-muted mb-0">Admin ID</p>
                        <h5>#{{ $admin->admin_id }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Full Name</p>
                        <h5>{{ $admin->name }}</h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Email Address</p>
                        <h5>{{ $admin->email }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Role</p>
                        <h5>
                            <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $admin->role)) }}</span>
                        </h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Last Login</p>
                        <h5>{{ $admin->last_login?->format('F d, Y H:i') ?? 'Never' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0">Created At</p>
                        <h5>{{ $admin->created_at->format('F d, Y H:i') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
