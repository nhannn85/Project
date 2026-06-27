@extends('layouts.admin')

@section('title', 'Users')
@section('header', 'Users')

@section('content')
    @if(session('success'))
        <div class="alert alert-success card-soft shadow-none">{{ session('success') }}</div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <div class="fw-semibold fs-5">User Management</div>
            <div class="small text-muted">All registered users</div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0 bg-white" style="border-radius:14px; overflow:hidden; border:1px solid rgba(31,138,76,.10)">
            <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th style="width:160px">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @php
                            $badgeClass = match($user->role) {
                                'admin' => 'bg-success',
                                'editor' => 'bg-info text-dark',
                                'customer' => 'bg-secondary',
                                default => 'bg-light text-dark border'
                            };
                        @endphp
                        <span class="badge rounded-pill {{ $badgeClass }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">No users found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
