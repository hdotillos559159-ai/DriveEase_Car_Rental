@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1">User Management</h2>
        <p class="text-muted mb-0">Admin can view and manage all registered users here.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Total Users</p>
                <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Admins</p>
                <h3 class="fw-bold text-primary mb-0">{{ $stats['total_admins'] }}</h3>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Staff</p>
                <h3 class="fw-bold text-info mb-0">{{ $stats['total_staff'] }}</h3>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Customers</p>
                <h3 class="fw-bold text-purple mb-0">{{ $stats['total_customers'] }}</h3>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Active</p>
                <h3 class="fw-bold text-success mb-0">{{ $stats['active_users'] }}</h3>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="stat-card h-100">
                <p class="text-muted small mb-1">Inactive</p>
                <h3 class="fw-bold text-danger mb-0">{{ $stats['inactive_users'] }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="filter-card mb-4">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Search name or email"
                    >
                </div>

                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="text-muted">{{ $user->id }}</td>

                            <td>
                                <div class="fw-semibold text-dark">{{ $user->name }}</div>
                            </td>

                            <td class="text-muted">{{ $user->email }}</td>

                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge rounded-pill badge-soft-admin px-3 py-2">Admin</span>
                                @elseif($user->role === 'staff')
                                    <span class="badge rounded-pill badge-soft-staff px-3 py-2">Staff</span>
                                @else
                                    <span class="badge rounded-pill badge-soft-customer px-3 py-2">Customer</span>
                                @endif
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="badge rounded-pill badge-soft-active px-3 py-2">Active</span>
                                @else
                                    <span class="badge rounded-pill badge-soft-inactive px-3 py-2">Inactive</span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}
                            </td>

                            <td>
                                <div class="action-btns">
                                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        >
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="delete-form" onsubmit="return handleDelete(event, { title: 'Delete this user?', confirmButtonText: 'Yes, Delete', icon: 'warning' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection