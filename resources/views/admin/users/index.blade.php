@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<!-- Sidebar Navigation (same as dashboard) -->
<div class="admin-container">
    <nav class="admin-sidebar">
        <div class="sidebar-header">
            <div class="logo-wrapper">
                <i class="fas fa-shield-alt logo-icon"></i>
                <h3>Admin Panel</h3>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="sidebar-menu">
            <div class="sidebar-search">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Search..." id="sidebarSearch">
                </div>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                        <span class="badge bg-primary float-end">{{ $totalUsers }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.chats') }}">
                        <i class="fas fa-comments"></i>
                        <span>Chats</span>
                        <span class="badge bg-info float-end">{{ $totalChats }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.chats.create') }}">
                        <i class="fas fa-plus-circle"></i>
                        <span>Create Chat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#reportsModal">
                        <i class="fas fa-chart-line"></i>
                        <span>Analytics</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i>Account Settings</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-bell me-2"></i>Notifications</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#themeModal"><i class="fas fa-palette me-2"></i>Theme</a></li>
                    </ul>
                </li>
            </ul>

            <div class="sidebar-footer">
                <div class="user-info">
                    <img src="{{ Auth::user()->getProfileImageUrl() }}"
                        class="user-avatar"
                        alt="{{ Auth::user()->name }}">
                    <div class="user-details">
                        <h6>{{ Auth::user()->name }}</h6>
                        <small>{{ ucfirst(Auth::user()->role) }}</small>
                    </div>
                </div>
                <a href="{{ route('logout') }}" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Header -->
        <header class="admin-header">
            <div class="header-left">
                <h1 class="page-title">
                    <i class="fas fa-users-cog me-2"></i>
                    User Management
                </h1>

            </div>

            <div class="header-right">
                <div class="header-actions">
                    <button class="btn btn-light me-2" id="refreshBtn" title="Refresh Users">
                        <i class="fas fa-sync-alt"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-filter"></i>
                            <span class="badge bg-secondary">Filter</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <h6 class="dropdown-header">Filter Users</h6>
                            <a class="dropdown-item" href="{{ route('admin.users') }}">
                                <i class="fas fa-users me-2"></i>All Users
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.users') }}?filter=active">
                                <i class="fas fa-user-check me-2"></i>Active Only
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.users') }}?filter=inactive">
                                <i class="fas fa-user-slash me-2"></i>Inactive Only
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.users') }}?filter=admin">
                                <i class="fas fa-crown me-2"></i>Admins Only
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" id="exportUsers">
                                <i class="fas fa-download me-2"></i>Export Users
                            </a>
                        </div>
                    </div>

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                        <i class="fas fa-user-plus me-2"></i>Add User
                    </button>
                </div>
            </div>
        </header>

        <!-- Users Content -->
        <div class="dashboard-content">
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-primary shadow h-100 animated-card" data-animation="fadeInUp">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-primary mb-1">Total Users</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $totalUsers }}">0</div>
                                    <div class="mt-2">
                                        <span class="text-success">
                                            <i class="fas fa-arrow-up me-1"></i>12%
                                        </span>
                                        <small class="text-muted ms-2">From last week</small>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-users fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <span class="text-primary">All registered users</span>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-success shadow h-100 animated-card" data-animation="fadeInUp" data-delay="100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-success mb-1">Active Users</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $activeUsers }}">0</div>
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-25 text-success">
                                            {{ number_format(($activeUsers / max($totalUsers, 1)) * 100, 1) }}% Active
                                        </span>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-user-check fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.users') }}?filter=active" class="text-success">
                                View Active <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-info shadow h-100 animated-card" data-animation="fadeInUp" data-delay="200">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-info mb-1">Administrators</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $adminUsers }}">0</div>
                                    <div class="mt-2">
                                        <span class="text-info">
                                            <i class="fas fa-crown me-1"></i>{{ $adminUsers }} Users
                                        </span>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-shield-alt fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.users') }}?filter=admin" class="text-info">
                                View Admins <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-warning shadow h-100 animated-card" data-animation="fadeInUp" data-delay="300">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-warning mb-1">New This Month</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $newUsersThisMonth }}">0</div>
                                    <div class="mt-2">
                                        <span class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>Monthly Growth
                                        </span>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-user-plus fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.users') }}?filter=recent" class="text-warning">
                                View Recent <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="card shadow animated-card" data-animation="fadeIn">
                <div class="card-header bg-gradient-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Users List</h5>
                        <small class="opacity-75">{{ $users->total() }} users found</small>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" class="form-control" placeholder="Search users..." id="searchUsers">
                            <button class="btn btn-light" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-columns me-1"></i> Columns
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-item">
                                    <div class="form-check">
                                        <input class="form-check-input column-toggle" type="checkbox" value="email" checked>
                                        <label class="form-check-label">Email</label>
                                    </div>
                                </li>
                                <li class="dropdown-item">
                                    <div class="form-check">
                                        <input class="form-check-input column-toggle" type="checkbox" value="role" checked>
                                        <label class="form-check-label">Role</label>
                                    </div>
                                </li>
                                <li class="dropdown-item">
                                    <div class="form-check">
                                        <input class="form-check-input column-toggle" type="checkbox" value="status" checked>
                                        <label class="form-check-label">Status</label>
                                    </div>
                                </li>
                                <li class="dropdown-item">
                                    <div class="form-check">
                                        <input class="form-check-input column-toggle" type="checkbox" value="joined" checked>
                                        <label class="form-check-label">Joined</label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="usersTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 40px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                    </th>
                                    <th class="user-column">User</th>
                                    <th class="email-column">Email</th>
                                    <th class="role-column">Role</th>
                                    <th class="status-column">Status</th>
                                    <th class="joined-column">Joined</th>
                                    <th class="text-end pe-4" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr class="user-row" data-user-id="{{ $user->id }}">
                                    <td class="ps-4">
                                        <div class="form-check">
                                            <input class="form-check-input user-checkbox" type="checkbox" value="{{ $user->id }}">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3 position-relative">
                                                <img src="{{ $user->getProfileImageUrl() }}"
                                                    class="rounded-circle"
                                                    width="40"
                                                    height="40"
                                                    alt="{{ $user->name }}">
                                                <span class="status-indicator {{ $user->is_active ? 'active' : 'inactive' }}"></span>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $user->name }}</div>
                                                <small class="text-muted">ID: {{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;">
                                            {{ $user->email }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-secondary' }} rounded-pill px-3 py-1">
                                            <i class="fas {{ $user->role == 'admin' ? 'fa-crown' : 'fa-user' }} me-1"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-warning' }} rounded-pill px-3 py-1">
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            {{ $user->created_at->format('M d, Y') }}
                                        </div>
                                        <div class="extra-small text-muted">
                                            {{ $user->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-secondary btn-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editUserModal" data-user-id="{{ $user->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-info btn-action" title="View Details" data-bs-toggle="modal" data-bs-target="#viewUserModal" data-user-id="{{ $user->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-warning btn-action" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}" data-action="toggle" data-user-id="{{ $user->id }}">
                                                <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check-circle' }}"></i>
                                            </button>
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-outline-secondary btn-action dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" href="#" data-action="impersonate" data-user-id="{{ $user->id }}">
                                                            <i class="fas fa-user-secret me-2"></i>Impersonate
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" data-action="reset-password" data-user-id="{{ $user->id }}">
                                                            <i class="fas fa-key me-2"></i>Reset Password
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" data-action="delete" data-user-id="{{ $user->id }}">
                                                            <i class="fas fa-trash me-2"></i>Delete User
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-transparent py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-outline-danger" id="deleteSelectedBtn" disabled>
                                <i class="fas fa-trash me-1"></i> Delete Selected
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" id="exportSelectedBtn" disabled>
                                <i class="fas fa-download me-1"></i> Export Selected
                            </button>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autoRefreshUsers">
                                <label class="form-check-label small" for="autoRefreshUsers">Auto Refresh</label>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small text-muted">
                                Showing {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users
                            </span>
                            {{ $users->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk Actions Card -->
            <div class="card shadow mt-4 animated-card" data-animation="fadeInUp">
                <div class="card-header bg-light py-3">
                    <h6 class="mb-0"><i class="fas fa-tasks me-2"></i>Bulk Operations</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-success" id="activateSelectedBtn" disabled>
                                    <i class="fas fa-check-circle me-2"></i>Activate Selected
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-warning" id="deactivateSelectedBtn" disabled>
                                    <i class="fas fa-ban me-2"></i>Deactivate Selected
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-info" id="makeAdminBtn" disabled>
                                    <i class="fas fa-crown me-2"></i>Make Admin
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-grid">
                                <button class="btn btn-outline-secondary" id="makeUserBtn" disabled>
                                    <i class="fas fa-user me-2"></i>Make Regular User
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Create New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.create') }}" id="createUserForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" placeholder="******" required>
                            <button class="btn btn-outline-secondary" type="button" id="generatePassword">
                                <i class="fas fa-key"></i> Generate
                            </button>
                        </div>
                        <div class="form-text">Minimum 8 characters</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="user">Regular User</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="createUserActive" checked>
                        <label class="form-check-label" for="createUserActive">Active Account</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="" id="editUserForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="name" class="form-control" id="editUserName" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" id="editUserEmail" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" id="editUserRole">
                            <option value="user">Regular User</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editUserActive">
                        <label class="form-check-label" for="editUserActive">Active Account</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <img src="" class="rounded-circle border" width="100" height="100" id="viewUserAvatar" alt="User Avatar">
                    <h4 class="mt-3 mb-1" id="viewUserName"></h4>
                    <p class="text-muted mb-0" id="viewUserEmail"></p>
                    <div class="mt-2">
                        <span class="badge" id="viewUserRole"></span>
                        <span class="badge ms-2" id="viewUserStatus"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-muted small">User ID</h6>
                                <p class="card-text fw-bold" id="viewUserId"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-muted small">Joined</h6>
                                <p class="card-text fw-bold" id="viewUserJoined"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body">
                        <h6 class="card-title text-muted small">Last Login</h6>
                        <p class="card-text fw-bold" id="viewUserLastLogin"></p>
                    </div>
                </div>
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="card-title text-muted small">Account Information</h6>
                        <div class="small">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Email Verified:</span>
                                <span class="fw-bold" id="viewUserEmailVerified"></span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Chats Created:</span>
                                <span class="fw-bold" id="viewUserChatsCount"></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Messages Sent:</span>
                                <span class="fw-bold" id="viewUserMessagesCount"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="editFromViewBtn">
                    <i class="fas fa-edit me-2"></i> Edit User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modals (same as dashboard) -->
@include('admin.partials.modals')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap');

    :root {
        --sidebar-width: 260px;
        --sidebar-collapsed-width: 80px;
        --header-height: 70px;
        --primary-color: #4361ee;
        --secondary-color: #6c757d;
        --success-color: #2ec4b6;
        --info-color: #3a86ff;
        --warning-color: #ff9f1c;
        --danger-color: #ef233c;
        --dark-color: #2b2d42;
        --light-color: #f8f9fa;
        --sidebar-bg: #111827;
        --sidebar-color: #9ca3af;
        --sidebar-active: #4361ee;
        --card-bg: #ffffff;
        --body-bg: #f3f4f6;
        --transition-speed: 0.3s;
        --font-main: 'Inter', sans-serif;
        --font-heading: 'Outfit', sans-serif;
    }

    body {
        font-family: var(--font-main);
        background-color: var(--body-bg);
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: var(--font-heading);
    }

    .admin-container {
        display: flex;
        min-height: 100vh;
        background-color: var(--body-bg);
    }

    /* Sidebar Styles */
    .admin-sidebar {
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        color: var(--sidebar-color);
        transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
        position: fixed;
        top: 60px;
        /* Offset for global navbar */
        height: calc(100vh - 60px);
        z-index: 1000;
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.05);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        flex-direction: column;
    }

    .admin-sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .admin-sidebar.collapsed .sidebar-header h3,
    .admin-sidebar.collapsed .nav-link span,
    .admin-sidebar.collapsed .nav-link .badge,
    .admin-sidebar.collapsed .sidebar-search,
    .admin-sidebar.collapsed .user-details,
    .admin-sidebar.collapsed .logout-btn {
        display: none;
    }

    .admin-sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 0.75rem;
    }

    .admin-sidebar.collapsed .nav-link i {
        margin-right: 0;
    }

    .admin-sidebar.collapsed .sidebar-footer .user-info {
        justify-content: center;
    }

    .sidebar-header {
        padding: 1.5rem 1.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        /* Prevent header from shrinking */
    }

    .logo-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .logo-icon {
        font-size: 1.8rem;
        color: var(--primary-color);
        filter: drop-shadow(0 0 10px rgba(67, 97, 238, 0.3));
    }

    .sidebar-header h3 {
        margin: 0;
        font-size: 1.25rem;
        color: white;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .sidebar-toggle {
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: var(--sidebar-color);
        font-size: 1rem;
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all var(--transition-speed) ease;
    }

    .sidebar-toggle:hover {
        background-color: var(--primary-color);
        color: white;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
    }

    .sidebar-menu {
        padding: 1.5rem 0.75rem;
        flex: 1;
        /* Fill remaining space */
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }

    .sidebar-search {
        padding: 0 0.5rem 1.5rem;
    }

    .sidebar-search .input-group {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 0.25rem 0.5rem;
        transition: all 0.3s ease;
    }

    .sidebar-search .input-group:focus-within {
        border-color: var(--primary-color);
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-search .input-group-text {
        background: transparent;
        border: none;
        color: var(--sidebar-color);
    }

    .sidebar-search .form-control {
        background: transparent;
        border: none;
        color: white;
        padding-left: 0;
        font-size: 0.9rem;
    }

    .sidebar-search .form-control:focus {
        box-shadow: none;
    }

    .sidebar-search .form-control::placeholder {
        color: rgba(156, 163, 175, 0.5);
    }

    .nav {
        flex: 1;
        gap: 0.25rem;
    }

    .nav-link {
        color: var(--sidebar-color);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        /* Gap is handled by icon margin or container logic now */
        transition: all var(--transition-speed) ease;
        text-decoration: none;
        font-weight: 500;
        border: 1px solid transparent;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.03);
        color: white;
        transform: translateX(4px);
    }

    .nav-link.active {
        background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(67, 97, 238, 0.05) 100%);
        color: var(--primary-color);
        border-color: rgba(67, 97, 238, 0.2);
    }

    /* Improved Icon Styling */
    .nav-link i {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        margin-right: 0.75rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .nav-link:hover i {
        background: white;
        color: var(--primary-color);
    }

    .nav-link.active i {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
    }

    .nav-link .badge {
        font-size: 0.7rem;
        padding: 0.35em 0.65em;
        border-radius: 6px;
        font-weight: 600;
    }

    .sidebar-footer {
        padding: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        margin-top: auto;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        padding: 0.5rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.03);
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    .user-details h6 {
        margin: 0;
        color: white;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .user-details small {
        color: var(--sidebar-color);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .logout-btn {
        color: var(--danger-color);
        padding: 0.75rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: all var(--transition-speed) ease;
        background: rgba(239, 35, 60, 0.1);
        font-weight: 500;
        font-size: 0.9rem;
    }

    .logout-btn:hover {
        background-color: var(--danger-color);
        color: white;
        box-shadow: 0 4px 12px rgba(239, 35, 60, 0.3);
    }

    /* Main Content Styles */
    .admin-main {
        flex: 1;
        margin-left: var(--sidebar-width);
        transition: margin-left var(--transition-speed) ease;
        display: flex;
        flex-direction: column;
    }

    .admin-sidebar.collapsed~.admin-main {
        margin-left: var(--sidebar-collapsed-width);
    }

    .admin-header {
        height: var(--header-height);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2rem;
        position: sticky;
        top: 60px;
        /* Offset for the global navbar */
        z-index: 999;
        transition: all 0.3s ease;
    }

    .header-left .page-title {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--dark-color);
        display: flex;
        align-items: center;
    }

    .header-left .page-title i {
        color: var(--primary-color);
        background: rgba(67, 97, 238, 0.1);
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin-right: 10px;
        font-size: 1rem;
    }

    .header-left .breadcrumb {
        margin-top: 0.25rem;
        font-size: 0.85rem;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header-actions .btn {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        color: var(--secondary-color);
        transition: all 0.2s;
        padding: 0 0.8rem;
    }

    .header-actions .btn:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(67, 97, 238, 0.25);
        border-color: var(--primary-color);
    }

    .notification-badge {
        position: absolute;
        top: -2px;
        right: -2px;
        background-color: var(--danger-color);
        color: white;
        font-size: 0.65rem;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
    }

    /* Dashboard Content */
    .dashboard-content {
        padding: 2rem;
        max-width: 1600px;
        margin: 0 auto;
        width: 100%;
    }

    /* Card Styles */
    .card {
        border: none;
        border-radius: 16px;
        background: var(--card-bg);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        padding: 1.25rem 1.5rem;
    }

    .stats-card {
        transition: all var(--transition-speed) ease;
        border: none;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 100%);
        z-index: -1;
    }

    /* Removed border-left styles for a cleaner look, using backgrounds for icons instead */
    .border-start-primary,
    .border-start-success,
    .border-start-info,
    .border-start-warning {
        border-left: none !important;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
    }

    .card-body {
        padding: 1.5rem;
    }

    .stats-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        opacity: 1;
        transition: transform 0.3s ease;
    }

    /* Specific Colors for Stats Icons */
    .border-start-primary .stats-icon {
        background: rgba(67, 97, 238, 0.1);
        color: var(--primary-color);
    }

    .border-start-success .stats-icon {
        background: rgba(46, 196, 182, 0.1);
        color: var(--success-color);
    }

    .border-start-info .stats-icon {
        background: rgba(58, 134, 255, 0.1);
        color: var(--info-color);
    }

    .border-start-warning .stats-icon {
        background: rgba(255, 159, 28, 0.1);
        color: var(--warning-color);
    }

    .stats-card:hover .stats-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stats-counter {
        color: var(--dark-color);
        margin-top: 0.5rem;
    }

    /* Action Cards */
    .action-card {
        transition: all var(--transition-speed) ease;
        border: 1px solid rgba(0, 0, 0, 0.03);
        height: 100%;
    }

    .action-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(67, 97, 238, 0.1);
        border-color: rgba(67, 97, 238, 0.2);
    }

    .action-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    /* Recent Users Table Enhancement */
    .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .table thead th {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
        background: rgba(0, 0, 0, 0.02);
        color: var(--secondary-color);
        border-top: none;
    }

    .table tbody td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        font-size: 0.9rem;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-row {
        transition: background-color 0.2s ease;
    }

    .user-row:hover {
        background-color: rgba(0, 0, 0, 0.01);
    }

    /* List Group / Chat Items Enhancement */
    .list-group-item {
        border: none;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        transition: all 0.2s;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .chat-item:hover {
        background-color: rgba(0, 0, 0, 0.01);
        transform: translateX(5px);
    }

    /* Dark Mode Specific Overrides for Tables/Lists */
    [data-theme="dark"] .table thead th {
        background: rgba(30, 41, 59, 0.8) !important;
        color: #94a3b8;
        /* Secondary color for dark mode */
        border-color: rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .table tbody td {
        border-color: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
    }

    [data-theme="dark"] .user-row:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }

    [data-theme="dark"] .list-group-item {
        background-color: transparent !important;
        border-color: rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .chat-item:hover {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }

    /* Fix for the badges in lists */
    .badge.bg-light {
        background: rgba(0, 0, 0, 0.05) !important;
        color: var(--dark-color) !important;
    }

    [data-theme="dark"] .badge.bg-light {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #f8f9fa !important;
    }

    /* Dark Mode - Enhanced */
    [data-theme="dark"] {
        --body-bg: #0f172a;
        --card-bg: #1e293b;
        --light-color: #1e293b;
        --dark-color: #f8f9fa;
        --secondary-color: #94a3b8;
    }

    [data-theme="dark"] .admin-container {
        background-color: var(--body-bg);
    }

    [data-theme="dark"] .admin-header {
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .card {
        background-color: var(--card-bg);
        color: #f8f9fa;
    }

    [data-theme="dark"] .header-actions .btn {
        background: rgba(255, 255, 255, 0.05);
        border-color: transparent;
        color: #cbd5e1;
    }

    [data-theme="dark"] .header-actions .btn:hover {
        background: var(--primary-color);
        color: white;
    }

    [data-theme="dark"] .header-left .page-title {
        color: white;
    }

    [data-theme="dark"] .table {
        color: #cbd5e1;
    }

    /* Forced override for bootstrap table-light */
    [data-theme="dark"] .table-light {
        background-color: #334155 !important;
        color: #e2e8f0;
    }

    [data-theme="dark"] .table-light th {
        background-color: #334155 !important;
        color: #cbd5e1 !important;
        border-color: rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .text-muted {
        color: #64748b !important;
    }

    [data-theme="dark"] .sidebar-search .input-group {
        background: rgba(0, 0, 0, 0.2);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }

        .admin-sidebar.show {
            transform: translateX(0);
        }

        .admin-main {
            margin-left: 0;
        }

        .admin-header {
            padding: 0 1rem;
        }

        .dashboard-content {
            padding: 1rem;
        }

        .header-right {
            gap: 0.5rem;
        }
    }

    /* Mobile Menu Button */
    .mobile-menu-btn {
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1001;
        padding: 0.5rem;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        display: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .mobile-menu-btn:hover {
        transform: scale(1.05);
    }

    @media (max-width: 992px) {
        .mobile-menu-btn {
            display: block;
        }

        .sidebar-toggle {
            display: none;
        }
    }

    /* Spin Animation */
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .spin {
        animation: spin 0.7s linear infinite;
    }

    /* Additional Post-Merge Styles for User Management */
    /* Additional styles specific to user management */
    .status-indicator {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid white;
    }

    .status-indicator.active {
        background-color: var(--success-color);
    }

    .status-indicator.inactive {
        background-color: var(--warning-color);
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .user-checkbox:checked+.user-row {
        background-color: rgba(67, 97, 238, 0.05);
    }

    .extra-small {
        font-size: 0.7rem;
    }

    /* Hover effects */
    .user-row:hover {
        background-color: rgba(0, 0, 0, 0.01);
        cursor: pointer;
    }

    /* Dark mode adjustments - merged overrides */
    [data-theme="dark"] .user-row:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }

    [data-theme="dark"] .card-header.bg-light {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    [data-theme="dark"] .bg-light {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .btn-group-sm {
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-action {
            margin-bottom: 2px;
        }

        .header-actions .btn {
            padding: 0.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- DASHBOARD COMMON LOGIC ---

        // Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.admin-sidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            });
        }

        // Restore sidebar state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Live Time
        function updateLiveTime() {
            const liveTime = document.getElementById('liveTime');
            if (liveTime) {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                liveTime.textContent = timeString;
            }
        }

        updateLiveTime();
        setInterval(updateLiveTime, 1000);

        // Animated Cards
        const animatedCards = document.querySelectorAll('.animated-card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        animatedCards.forEach(card => observer.observe(card));

        // Animated Counters
        const counters = document.querySelectorAll('.stats-counter');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    startCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        counters.forEach(counter => counterObserver.observe(counter));

        function startCounter(element) {
            const target = parseInt(element.dataset.target);
            if (isNaN(target)) return;
            const duration = 1500;
            const step = target / (duration / 16);
            let current = 0;

            const updateCounter = () => {
                current += step;
                if (current < target) {
                    element.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target;
                    element.classList.add('counter-animate');
                }
            };

            updateCounter();
        }

        // Refresh Button
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                refreshBtn.classList.add('spin');
                showToast('Refreshing data...', 'info');

                setTimeout(() => {
                    refreshBtn.classList.remove('spin');
                    window.location.reload();
                }, 1000);
            });
        }

        // Tooltips
        const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltips.forEach(el => new bootstrap.Tooltip(el));

        // Toast Notification
        window.showToast = function(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast-alert alert-${type}`;
            toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
            </div>
        `;

            document.body.appendChild(toast);

            setTimeout(() => toast.classList.add('show'), 10);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        };

        // Settings Modal
        const settingsModal = document.getElementById('settingsModal');
        const refreshSelect = document.getElementById('refreshInterval');
        const animationsToggle = document.getElementById('animationsToggle');
        const notificationsToggle = document.getElementById('notificationsToggle');
        const autoRefreshToggle = document.getElementById('autoRefreshToggle');
        const saveSettingsBtn = document.getElementById('saveSettings');

        if (saveSettingsBtn) {
            // Load saved settings
            const savedSettings = JSON.parse(localStorage.getItem('dashboardSettings')) || {};
            if (savedSettings.refreshInterval && refreshSelect) refreshSelect.value = savedSettings.refreshInterval;
            if (savedSettings.animations !== undefined && animationsToggle) animationsToggle.checked = savedSettings.animations;
            if (savedSettings.notifications !== undefined && notificationsToggle) notificationsToggle.checked = savedSettings.notifications;
            if (savedSettings.autoRefresh !== undefined && autoRefreshToggle) autoRefreshToggle.checked = savedSettings.autoRefresh;

            saveSettingsBtn.addEventListener('click', () => {
                const settings = {
                    refreshInterval: refreshSelect ? refreshSelect.value : 60000,
                    animations: animationsToggle ? animationsToggle.checked : true,
                    notifications: notificationsToggle ? notificationsToggle.checked : true,
                    autoRefresh: autoRefreshToggle ? autoRefreshToggle.checked : true
                };

                localStorage.setItem('dashboardSettings', JSON.stringify(settings));
                showToast('Settings saved successfully!', 'success');
                const modalInstance = bootstrap.Modal.getInstance(settingsModal);
                if (modalInstance) modalInstance.hide();
            });
        }

        // Theme Modal
        const themeModal = document.getElementById('themeModal');
        const colorOptions = document.querySelectorAll('.color-option');
        const applyThemeBtn = document.getElementById('applyTheme');

        if (colorOptions.length > 0) {
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        }

        if (applyThemeBtn) {
            applyThemeBtn.addEventListener('click', () => {
                const activeOption = document.querySelector('.color-option.active');
                if (activeOption) {
                    const selectedColor = activeOption.dataset.color;
                    localStorage.setItem('dashboardTheme', JSON.stringify({
                        color: selectedColor
                    }));
                    applyTheme(selectedColor);
                    showToast('Theme applied successfully!', 'success');
                    const modalInstance = bootstrap.Modal.getInstance(themeModal);
                    if (modalInstance) modalInstance.hide();
                }
            });
        }

        // Apply saved theme
        const savedTheme = JSON.parse(localStorage.getItem('dashboardTheme')) || {};
        if (savedTheme.color) {
            applyTheme(savedTheme.color);
        }

        function applyTheme(color) {
            if (color && color !== 'primary') {
                const root = document.documentElement;
                const colorMap = {
                    purple: '#6f42c1',
                    teal: '#20c9a6',
                    orange: '#fd7e14',
                    red: '#e74a3b'
                };

                if (colorMap[color]) {
                    root.style.setProperty('--primary-color', colorMap[color]);
                    root.style.setProperty('--sidebar-active', colorMap[color]);
                }
            }
        }

        // Mobile menu toggle
        const mobileMenuBtn = document.createElement('button');
        mobileMenuBtn.className = 'mobile-menu-btn';
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
        document.body.appendChild(mobileMenuBtn);

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 992 &&
                !sidebar.contains(e.target) &&
                !mobileMenuBtn.contains(e.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });

        // Search functionality (Sidebar)
        const sidebarSearch = document.getElementById('sidebarSearch');
        if (sidebarSearch) {
            sidebarSearch.addEventListener('input', (e) => {
                const searchTerm = e.target.value.toLowerCase();
                const navItems = document.querySelectorAll('.nav-link');

                navItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // --- SPECIFIC USER MANAGEMENT LOGIC ---

        // Checkbox selection
        const selectAll = document.getElementById('selectAll');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkActionBtns = document.querySelectorAll('#deleteSelectedBtn, #exportSelectedBtn, #activateSelectedBtn, #deactivateSelectedBtn, #makeAdminBtn, #makeUserBtn');

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkActions();
            });
        }

        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const selectedCount = document.querySelectorAll('.user-checkbox:checked').length;
            const anySelected = selectedCount > 0;

            bulkActionBtns.forEach(btn => {
                btn.disabled = !anySelected;
            });

            if (anySelected) {
                document.querySelectorAll('#deleteSelectedBtn, #exportSelectedBtn').forEach(btn => {
                    btn.innerHTML = `<i class="fas ${btn.id === 'deleteSelectedBtn' ? 'fa-trash' : 'fa-download'} me-1"></i> ${btn.id === 'deleteSelectedBtn' ? 'Delete' : 'Export'} (${selectedCount})`;
                });
            }
        }

        // Generate Password
        const generatePasswordBtn = document.getElementById('generatePassword');
        if (generatePasswordBtn) {
            generatePasswordBtn.addEventListener('click', function() {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
                let password = '';
                for (let i = 0; i < 12; i++) {
                    password += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                const passwordInput = document.querySelector('input[name="password"]');
                if (passwordInput) passwordInput.value = password;
                showToast('Password generated!', 'success');
            });
        }

        // User Actions (Toggle Status)
        document.querySelectorAll('.btn-action[data-action="toggle"]').forEach(btn => {
            btn.addEventListener('click', function() {
                const userId = this.dataset.userId;
                const isActive = this.querySelector('i').classList.contains('fa-ban');
                const action = isActive ? 'deactivate' : 'activate';

                if (confirm(`Are you sure you want to ${action} this user?`)) {
                    fetch(`/admin/users/${userId}/toggle`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast(`User ${action}d successfully!`, 'success');
                                setTimeout(() => window.location.reload(), 1000);
                            }
                        })
                        .catch(error => {
                            showToast('Error updating user', 'error');
                        });
                }
            });
        });

        // Edit User Modal
        const editUserModal = document.getElementById('editUserModal');
        if (editUserModal) {
            editUserModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.dataset.userId;
                const row = button.closest('.user-row');

                // Fill form with user data
                document.getElementById('editUserName').value = row.querySelector('.fw-bold').textContent;
                document.getElementById('editUserEmail').value = row.querySelector('.text-truncate').textContent.trim();
                document.getElementById('editUserRole').value = row.querySelector('.badge').textContent.toLowerCase().includes('admin') ? 'admin' : 'user';
                document.getElementById('editUserActive').checked = row.querySelector('.status-indicator').classList.contains('active');

                // Update form action
                document.getElementById('editUserForm').action = `/admin/users/${userId}`;
            });
        }

        // View User Modal
        const viewUserModal = document.getElementById('viewUserModal');
        if (viewUserModal) {
            viewUserModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.dataset.userId;
                const row = button.closest('.user-row');

                // Fill modal with user data
                document.getElementById('viewUserName').textContent = row.querySelector('.fw-bold').textContent;
                document.getElementById('viewUserEmail').textContent = row.querySelector('.text-truncate').textContent.trim();
                document.getElementById('viewUserAvatar').src = row.querySelector('.user-avatar img').src;

                // Set role badge
                const roleBadge = row.querySelector('.badge.bg-danger, .badge.bg-secondary');
                document.getElementById('viewUserRole').className = roleBadge.className;
                document.getElementById('viewUserRole').textContent = roleBadge.textContent;

                // Set status badge
                const statusBadge = row.querySelector('.badge.bg-success, .badge.bg-warning');
                document.getElementById('viewUserStatus').className = statusBadge.className;
                document.getElementById('viewUserStatus').textContent = statusBadge.textContent;

                // Set other info
                document.getElementById('viewUserId').textContent = userId;
                document.getElementById('viewUserJoined').textContent = row.querySelector('.small.text-muted').textContent;

                // Set edit button to open edit modal
                document.getElementById('editFromViewBtn').onclick = function() {
                    const modalInstance = bootstrap.Modal.getInstance(viewUserModal);
                    if (modalInstance) modalInstance.hide();
                    const editBtn = row.querySelector('[data-bs-target="#editUserModal"]');
                    if (editBtn) editBtn.click();
                };
            });
        }

        // Search functionality (User Table)
        const searchInput = document.getElementById('searchUsers');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#usersTable tbody tr');

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // Column visibility toggle
        document.querySelectorAll('.column-toggle').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const columnClass = this.value + '-column';
                const visible = this.checked;

                // Toggle column visibility
                document.querySelectorAll(`.${columnClass}`).forEach(cell => {
                    cell.style.display = visible ? '' : 'none';
                });

                // Save preference
                const columns = JSON.parse(localStorage.getItem('userColumns') || '{}');
                columns[this.value] = visible;
                localStorage.setItem('userColumns', JSON.stringify(columns));
            });
        });

        // Load column preferences
        const savedColumns = JSON.parse(localStorage.getItem('userColumns') || '{}');
        document.querySelectorAll('.column-toggle').forEach(checkbox => {
            if (savedColumns[checkbox.value] !== undefined) {
                checkbox.checked = savedColumns[checkbox.value];
                checkbox.dispatchEvent(new Event('change'));
            }
        });

        // Bulk actions (Delete)
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        if (deleteSelectedBtn) {
            deleteSelectedBtn.addEventListener('click', function() {
                const selectedIds = Array.from(document.querySelectorAll('.user-checkbox:checked'))
                    .map(cb => cb.value);

                if (selectedIds.length && confirm(`Delete ${selectedIds.length} user(s)? This action cannot be undone.`)) {
                    // Implement bulk delete
                    showToast('Deleting selected users...', 'info');
                }
            });
        }

        // Add toast styles (retained to ensure availability)
        const toastStyle = document.createElement('style');
        toastStyle.textContent = `
            .toast-alert {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                background: white;
                color: #333;
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                z-index: 9999;
                opacity: 0;
                transform: translateY(-20px);
                transition: all 0.3s ease;
                max-width: 350px;
                border-left: 4px solid var(--primary-color);
            }
            
            .toast-alert.show {
                opacity: 1;
                transform: translateY(0);
            }
            
            .toast-alert.alert-success {
                border-left-color: var(--success-color);
            }
            
            .toast-alert.alert-error {
                border-left-color: var(--danger-color);
            }
            
            .toast-alert.alert-info {
                border-left-color: var(--info-color);
            }
            
            .toast-alert.alert-warning {
                border-left-color: var(--warning-color);
            }
        `;
        document.head.appendChild(toastStyle);
    });
</script>
@endsection