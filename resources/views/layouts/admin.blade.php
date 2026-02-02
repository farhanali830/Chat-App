@extends('layouts.app')

@section('content')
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
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                        @if(isset($stats['total_users']))
                        <span class="badge bg-primary float-end">{{ $stats['total_users'] }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.chats') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('admin.chats') }}">
                        <i class="fas fa-comments"></i>
                        <span>Chats</span>
                        @if(isset($stats['total_chats']))
                        <span class="badge bg-info float-end">{{ $stats['total_chats'] }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.chats.create') ? 'active' : '' }}">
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
                @yield('header-content')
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
                            <!-- Dummy notifications for now, can be made dynamic later -->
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
                            <!-- Removed Dark Mode Toggle here as it is global now -->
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

        <!-- Dynamic Content -->
        <div class="dashboard-content">
            @yield('admin-content')
        </div>
    </main>
</div>

<!-- Reused Modals -->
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

    /* Additional layout styles specific to admin */
    .admin-container {
        display: flex;
        min-height: 100vh;
        background-color: var(--body-bg);
    }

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

    .admin-main {
        flex-grow: 1;
        margin-left: var(--sidebar-width);
        padding: 2rem;
        transition: all var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
    }

    .admin-sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .admin-sidebar.collapsed+.admin-main {
        margin-left: var(--sidebar-collapsed-width);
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

    .sidebar-toggle {
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: color 0.3s;
    }

    .sidebar-toggle:hover {
        color: #fff;
    }

    .sidebar-menu {
        flex-grow: 1;
        padding: 1rem 0;
        overflow-y: auto;
    }

    .sidebar-search {
        padding: 0 1.25rem 1.5rem;
    }

    .sidebar-search .input-group-text {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.05);
        color: var(--sidebar-color);
    }

    .sidebar-search .form-control {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.05);
        color: #fff;
    }

    .nav-item {
        margin-bottom: 0.25rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.85rem 1.5rem;
        color: var(--sidebar-color) !important;
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all 0.3s;
    }

    .nav-link:hover,
    .nav-link.active {
        background: rgba(67, 97, 238, 0.1);
        color: #fff !important;
        border-left-color: var(--primary-color);
    }

    .nav-link i {
        width: 24px;
        margin-right: 1rem;
        font-size: 1.1rem;
        text-align: center;
    }

    .sidebar-footer {
        padding: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-color);
    }

    .user-details h6 {
        color: #fff;
        margin: 0;
        font-size: 0.9rem;
    }

    .user-details small {
        color: var(--sidebar-color);
        font-size: 0.75rem;
    }


    /* Header Styles */
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        background: var(--card-bg);
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-color);
        margin: 0;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--danger-color);
        color: white;
        border-radius: 50%;
        padding: 0.25em 0.6em;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .current-time {
        margin-left: 1.5rem;
        font-weight: 500;
        color: var(--secondary-color);
        padding-left: 1.5rem;
        border-left: 1px solid var(--border-color);
    }

    /* Common Card Styles */
    .stats-card {
        border: none;
        border-radius: 1rem;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(67, 97, 238, 0.1);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }

        .admin-sidebar.active {
            transform: translateX(0);
        }

        .admin-main {
            margin-left: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Sidebar
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.admin-sidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
            });
        }

        // Live Time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            const dateString = now.toLocaleDateString([], {
                weekday: 'short',
                month: 'short',
                day: 'numeric'
            });
            const liveTimeElement = document.getElementById('liveTime');
            if (liveTimeElement) {
                liveTimeElement.textContent = `${dateString} | ${timeString}`;
            }
        }

        setInterval(updateTime, 1000);
        updateTime();
    });
</script>
@endsection