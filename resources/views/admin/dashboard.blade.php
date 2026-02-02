@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Sidebar Navigation -->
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
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                        <span class="badge bg-primary float-end">{{ $stats['total_users'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.chats') }}">
                        <i class="fas fa-comments"></i>
                        <span>Chats</span>
                        <span class="badge bg-info float-end">{{ $stats['total_chats'] }}</span>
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
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard Overview
                </h1>
            </div>

            <div class="header-right">
                <div class="header-actions">
                    <button class="btn btn-light me-2" id="refreshBtn" title="Refresh Dashboard">
                        <i class="fas fa-sync-alt"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <h6 class="dropdown-header">Notifications</h6>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-primary">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="notification-content">
                                        <h6>New User Registered</h6>
                                        <small>2 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-success">
                                        <i class="fas fa-comment"></i>
                                    </div>
                                    <div class="notification-content">
                                        <h6>New Chat Created</h6>
                                        <small>10 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item" href="#">
                                <div class="notification-item">
                                    <div class="notification-icon bg-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="notification-content">
                                        <h6>System Update Required</h6>
                                        <small>1 hour ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a class="dropdown-item text-center" href="#">View All Notifications</a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-cog"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#settingsModal">
                                <i class="fas fa-sliders-h me-2"></i>Dashboard Settings
                            </a>
                            <a class="dropdown-item" href="#" id="darkModeToggleBtn">
                                <i class="fas fa-moon me-2"></i>Toggle Dark Mode
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>

                <div class="current-time">
                    <i class="far fa-clock me-2"></i>
                    <span id="liveTime"></span>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-primary shadow h-100 animated-card" data-animation="fadeInUp">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-primary mb-1">Total Users</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $stats['total_users'] }}">0</div>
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
                            <a href="{{ route('admin.users') }}" class="text-primary">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-success shadow h-100 animated-card" data-animation="fadeInUp" data-delay="100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-success mb-1">Active Users</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $stats['active_users'] }}">0</div>
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-25 text-success">
                                            {{ number_format(($stats['active_users'] / max($stats['total_users'], 1)) * 100, 1) }}% Active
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
                                Active Users <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-info shadow h-100 animated-card" data-animation="fadeInUp" data-delay="200">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-info mb-1">Total Chats</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $stats['total_chats'] }}">0</div>
                                    <div class="mt-2">
                                        <span class="text-info">
                                            <i class="fas fa-plus me-1"></i>{{ $stats['today_chats'] ?? 0 }} Today
                                        </span>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-comments fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.chats') }}" class="text-info">
                                All Chats <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stats-card border-start-warning shadow h-100 animated-card" data-animation="fadeInUp" data-delay="300">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-uppercase text-warning mb-1">Active Chats</h6>
                                    <div class="h2 mb-0 font-weight-bold stats-counter" data-target="{{ $stats['active_chats'] }}">0</div>
                                    <div class="mt-2">
                                        <span class="text-muted">
                                            <i class="fas fa-clock me-1"></i>Avg. 24 min
                                        </span>
                                    </div>
                                </div>
                                <div class="stats-icon">
                                    <i class="fas fa-comment-dots fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('admin.chats') }}?filter=active" class="text-warning">
                                Live Chats <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow animated-card" data-animation="fadeIn">
                        <div class="card-header bg-gradient-primary text-white py-3">
                            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-3 col-md-6">
                                    <a href="{{ route('admin.chats.create') }}" class="card action-card h-100 text-decoration-none hover-lift">
                                        <div class="card-body text-center p-4">
                                            <div class="action-icon mb-3">
                                                <i class="fas fa-plus-circle fa-3x text-primary"></i>
                                            </div>
                                            <h5 class="card-title text-primary mb-2">Create Chat</h5>
                                            <p class="card-text text-muted small">Start new conversation</p>
                                            <div class="action-badge">
                                                <span class="badge bg-primary">Quick</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <a href="{{ route('admin.users') }}" class="card action-card h-100 text-decoration-none hover-lift">
                                        <div class="card-body text-center p-4">
                                            <div class="action-icon mb-3">
                                                <i class="fas fa-user-cog fa-3x text-secondary"></i>
                                            </div>
                                            <h5 class="card-title text-secondary mb-2">Manage Users</h5>
                                            <p class="card-text text-muted small">User management</p>
                                            <div class="action-badge">
                                                <span class="badge bg-secondary">{{ $stats['total_users'] }} Users</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <a href="{{ route('admin.chats') }}" class="card action-card h-100 text-decoration-none hover-lift">
                                        <div class="card-body text-center p-4">
                                            <div class="action-icon mb-3">
                                                <i class="fas fa-comments fa-3x text-info"></i>
                                            </div>
                                            <h5 class="card-title text-info mb-2">Manage Chats</h5>
                                            <p class="card-text text-muted small">Monitor conversations</p>
                                            <div class="action-badge">
                                                <span class="badge bg-info">{{ $stats['total_chats'] }} Chats</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <a href="#" class="card action-card h-100 text-decoration-none hover-lift" data-bs-toggle="modal" data-bs-target="#reportsModal">
                                        <div class="card-body text-center p-4">
                                            <div class="action-icon mb-3">
                                                <i class="fas fa-chart-line fa-3x text-success"></i>
                                            </div>
                                            <h5 class="card-title text-success mb-2">View Reports</h5>
                                            <p class="card-text text-muted small">Analytics & insights</p>
                                            <div class="action-badge">
                                                <span class="badge bg-success">New</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <!-- Recent Users -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow animated-card" data-animation="fadeInLeft">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="fas fa-user-clock me-2 text-primary"></i>Recent Users</h5>
                            <div class="header-actions">
                                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">
                                    View All <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">User</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th class="text-end pe-4">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentUsers as $user)
                                        <tr class="user-row">
                                            <td class="ps-4">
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
                                                        <small class="text-muted">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-secondary' }} rounded-pill px-3 py-1">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-warning' }} rounded-pill px-3 py-1">
                                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group">
                                                    <a href="#" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="#" class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Chats -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow animated-card" data-animation="fadeInRight">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0"><i class="fas fa-comments me-2 text-primary"></i>Recent Chats</h5>
                            <a href="{{ route('admin.chats') }}" class="btn btn-sm btn-outline-primary">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach($recentChats as $chat)
                                <div class="list-group-item chat-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="mb-0 me-2">{{ $chat->name }}</h6>
                                                <span class="badge bg-light text-dark rounded-pill">
                                                    <i class="fas fa-user-friends me-1"></i>{{ $chat->users->count() }}
                                                </span>
                                            </div>
                                            <div class="participants mb-2">
                                                @foreach($chat->users->take(3) as $user)
                                                <img src="{{ $user->getProfileImageUrl() }}"
                                                    class="rounded-circle border border-white"
                                                    width="28"
                                                    height="28"
                                                    title="{{ $user->name }}"
                                                    data-bs-toggle="tooltip">
                                                @endforeach
                                                @if($chat->users->count() > 3)
                                                <span class="badge bg-secondary rounded-pill">+{{ $chat->users->count() - 3 }}</span>
                                                @endif
                                            </div>
                                            <div class="chat-meta">
                                                <small class="text-muted me-3">
                                                    <i class="far fa-clock me-1"></i>{{ $chat->created_at->diffForHumans() }}
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-message me-1"></i>{{ $chat->messages_count ?? 0 }} messages
                                                </small>
                                            </div>
                                        </div>
                                        <div class="dropdown ms-3">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="copyToClipboard('{{ $chat->getChatLink() }}')">
                                                        <i class="fas fa-link me-2"></i>Copy Link
                                                    </a>
                                                </li>
                                                <li><a class="dropdown-item" href="#"><i class="fas fa-eye me-2"></i>View Details</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modals (now included directly) -->

<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-sliders-h me-2"></i>Dashboard Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Refresh Interval</label>
                    <select class="form-select" id="refreshInterval">
                        <option value="0">Manual</option>
                        <option value="30000">30 seconds</option>
                        <option value="60000" selected>1 minute</option>
                        <option value="300000">5 minutes</option>
                        <option value="900000">15 minutes</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Default View</label>
                    <select class="form-select" id="defaultView">
                        <option value="cards" selected>Cards View</option>
                        <option value="table">Table View</option>
                        <option value="compact">Compact View</option>
                    </select>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="animationsToggle" checked>
                    <label class="form-check-label" for="animationsToggle">Enable Animations</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="notificationsToggle" checked>
                    <label class="form-check-label" for="notificationsToggle">Enable Notifications</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
                    <label class="form-check-label" for="autoRefreshToggle">Auto Refresh</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveSettings">Save Settings</button>
            </div>
        </div>
    </div>
</div>

<!-- Reports Modal -->
<div class="modal fade" id="reportsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-chart-line me-2"></i>Analytics & Reports</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">User Growth</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h3 class="mb-0">{{ $stats['total_users'] }}</h3>
                                        <small>Total Users</small>
                                    </div>
                                    <div class="text-success">
                                        <i class="fas fa-arrow-up fa-2x"></i>
                                        <div>12%</div>
                                    </div>
                                </div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: 75%"></div>
                                </div>
                                <small class="text-muted">Active: {{ $stats['active_users'] }} ({{ number_format(($stats['active_users'] / max($stats['total_users'], 1)) * 100, 1) }}%)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Chat Activity</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h3 class="mb-0">{{ $stats['total_chats'] }}</h3>
                                        <small>Total Chats</small>
                                    </div>
                                    <div class="text-info">
                                        <i class="fas fa-comments fa-2x"></i>
                                    </div>
                                </div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-info" style="width: 60%"></div>
                                </div>
                                <small class="text-muted">Active: {{ $stats['active_chats'] }} chats</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Recent Activity Timeline</h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"></div>
                                        <div class="timeline-content">
                                            <h6>New user registered</h6>
                                            <small class="text-muted">2 minutes ago</small>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-success"></div>
                                        <div class="timeline-content">
                                            <h6>Chat room created</h6>
                                            <small class="text-muted">10 minutes ago</small>
                                        </div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-warning"></div>
                                        <div class="timeline-content">
                                            <h6>System maintenance scheduled</h6>
                                            <small class="text-muted">1 hour ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Generate Report</button>
            </div>
        </div>
    </div>
</div>

<!-- Theme Modal -->
<div class="modal fade" id="themeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-palette me-2"></i>Theme Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <label class="form-label mb-3">Primary Color</label>
                    <div class="color-options d-flex gap-2">
                        <div class="color-option active" data-color="primary" style="background-color: #4e73df;"></div>
                        <div class="color-option" data-color="purple" style="background-color: #6f42c1;"></div>
                        <div class="color-option" data-color="teal" style="background-color: #20c9a6;"></div>
                        <div class="color-option" data-color="orange" style="background-color: #fd7e14;"></div>
                        <div class="color-option" data-color="red" style="background-color: #e74a3b;"></div>
                    </div>
                </div>
                <!-- Theme Mode Removed in favor of global toggle -->
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="sidebarIconsToggle" checked>
                    <label class="form-check-label" for="sidebarIconsToggle">Show Sidebar Icons</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="compactModeToggle">
                    <label class="form-check-label" for="compactModeToggle">Compact Mode</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="applyTheme">Apply Theme</button>
            </div>
        </div>
    </div>
</div>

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
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        color: var(--secondary-color);
        transition: all 0.2s;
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
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.admin-sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');

            // Save sidebar state
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });

        // Restore sidebar state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Live Time
        function updateLiveTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('liveTime').textContent = timeString;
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
        refreshBtn.addEventListener('click', () => {
            refreshBtn.classList.add('spin');
            showToast('Refreshing dashboard...', 'info');

            // Simulate refresh
            setTimeout(() => {
                refreshBtn.classList.remove('spin');
                showToast('Dashboard refreshed!', 'success');

                // Update counters
                counters.forEach(counter => {
                    const current = parseInt(counter.textContent);
                    counter.textContent = current + Math.floor(Math.random() * 2);
                });
            }, 1000);
        });

        // Tooltips
        const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltips.forEach(el => new bootstrap.Tooltip(el));

        // Copy to Clipboard
        window.copyToClipboard = function(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast('Chat link copied to clipboard!', 'success');
            }).catch(err => {
                showToast('Failed to copy: ' + err, 'error');
            });
        };

        // Toast Notification
        function showToast(message, type = 'info') {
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
        }

        // Settings Modal
        const settingsModal = document.getElementById('settingsModal');
        const refreshSelect = document.getElementById('refreshInterval');
        const animationsToggle = document.getElementById('animationsToggle');
        const notificationsToggle = document.getElementById('notificationsToggle');
        const autoRefreshToggle = document.getElementById('autoRefreshToggle');
        const saveSettingsBtn = document.getElementById('saveSettings');

        // Load saved settings
        const savedSettings = JSON.parse(localStorage.getItem('dashboardSettings')) || {};
        if (savedSettings.refreshInterval) refreshSelect.value = savedSettings.refreshInterval;
        if (savedSettings.animations !== undefined) animationsToggle.checked = savedSettings.animations;
        if (savedSettings.notifications !== undefined) notificationsToggle.checked = savedSettings.notifications;
        if (savedSettings.autoRefresh !== undefined) autoRefreshToggle.checked = savedSettings.autoRefresh;

        // Save settings
        saveSettingsBtn.addEventListener('click', () => {
            const settings = {
                refreshInterval: refreshSelect.value,
                animations: animationsToggle.checked,
                notifications: notificationsToggle.checked,
                autoRefresh: autoRefreshToggle.checked
            };

            localStorage.setItem('dashboardSettings', JSON.stringify(settings));
            showToast('Settings saved successfully!', 'success');
            bootstrap.Modal.getInstance(settingsModal).hide();
        });

        // Theme Modal
        const themeModal = document.getElementById('themeModal');
        const colorOptions = document.querySelectorAll('.color-option');

        const applyThemeBtn = document.getElementById('applyTheme');

        // Color selection
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                colorOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
            });
        });



        // Apply theme
        applyThemeBtn.addEventListener('click', () => {
            const selectedColor = document.querySelector('.color-option.active').dataset.color;

            localStorage.setItem('dashboardTheme', JSON.stringify({
                color: selectedColor
            }));

            applyTheme(selectedColor);
            showToast('Theme applied successfully!', 'success');
            bootstrap.Modal.getInstance(themeModal).hide();
        });

        // Apply saved theme
        const savedTheme = JSON.parse(localStorage.getItem('dashboardTheme')) || {};
        if (savedTheme.color) {
            applyTheme(savedTheme.color);
        }

        function applyTheme(color) {
            // Apply color theme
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

        // Search functionality
        const sidebarSearch = document.getElementById('sidebarSearch');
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

        // Auto-refresh functionality
        let refreshInterval = 60000; // 1 minute default
        let refreshTimer;

        function startAutoRefresh() {
            if (refreshInterval > 0 && autoRefreshToggle.checked) {
                refreshTimer = setInterval(() => {
                    if (document.visibilityState === 'visible') {
                        showToast('Auto-refreshing data...', 'info');
                        counters.forEach(counter => {
                            const current = parseInt(counter.textContent);
                            counter.textContent = current + Math.floor(Math.random() * 2);
                        });
                    }
                }, refreshInterval);
            }
        }

        function stopAutoRefresh() {
            if (refreshTimer) {
                clearInterval(refreshTimer);
            }
        }

        // Start auto-refresh
        startAutoRefresh();

        // Update auto-refresh when settings change
        refreshSelect.addEventListener('change', () => {
            refreshInterval = parseInt(refreshSelect.value);
            stopAutoRefresh();
            startAutoRefresh();
        });

        autoRefreshToggle.addEventListener('change', () => {
            stopAutoRefresh();
            if (autoRefreshToggle.checked) {
                startAutoRefresh();
            }
        });
    });  
</script>
@endsection