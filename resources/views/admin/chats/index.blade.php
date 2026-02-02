@extends('layouts.app')

@section('title', 'Chats Management')

@section('content')
<div class="admin-container">
    <!-- Sidebar Navigation -->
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
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                        <!-- You might want to pass $totalUsers here if available, else remove/static -->
                        <!-- <span class="badge bg-primary float-end">...</span> -->
                    </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="{{ route('admin.chats') }}">
                        <i class="fas fa-comments"></i>
                        <span>Chats</span>
                        <span class="badge bg-info float-end">{{ $chats->total() }}</span>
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
                    <img src="{{ Auth::user()->getProfileImageUrl() }}" class="user-avatar" alt="{{ Auth::user()->name }}">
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
                    <i class="fas fa-comments me-2"></i>
                    Chats Management
                </h1>
            </div>

            <div class="header-right">
                <div class="header-actions">
                    <button class="btn btn-light me-2" id="refreshBtn" title="Refresh Chats">
                        <i class="fas fa-sync-alt"></i>
                    </button>

                    <a href="{{ route('admin.chats.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create New Chat
                    </a>
                </div>
            </div>
        </header>

        <!-- Chats Content -->
        <div class="dashboard-content">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Participants</th>
                                    <th>Created At</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chats as $chat)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initials bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: 600;">
                                                {{ substr($chat->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 text-dark">{{ $chat->name }}</h6>
                                                <small class="text-muted">ID: {{ $chat->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex -space-x-2">
                                            @foreach($chat->users as $u)
                                            <span class="badge bg-secondary me-1">{{ $u->name }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-dark">{{ $chat->created_at->format('M d, Y') }}</span>
                                            <small class="text-muted">{{ $chat->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button onclick="copyLink({{ $chat->id }})" class="btn btn-sm btn-light text-primary me-2" data-bs-toggle="tooltip" title="Copy Invite Link">
                                            <i class="fas fa-link"></i>
                                        </button>

                                        <form action="{{ route('admin.chats.delete', $chat->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this chat?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger" data-bs-toggle="tooltip" title="Delete Chat">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 py-3">
                    {{ $chats->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </main>
</div>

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

    .card-body {
        padding: 1.5rem;
    }

    /* Table Improvements */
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

    /* Dark Mode */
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
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
    }

    [data-theme="dark"] .table {
        color: #cbd5e1;
    }

    [data-theme="dark"] .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.02);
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

    /* Loading Spinner */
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

        .admin-sidebar.collapsed~.admin-main {
            margin-left: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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

        // Refresh Button
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                refreshBtn.classList.add('spin');
                // showToast('Refreshing chats...', 'info'); // Assuming showToast is global or we define it
                setTimeout(() => {
                    refreshBtn.classList.remove('spin');
                    window.location.reload();
                }, 1000);
            });
        }

        // Mobile Menu
        const mobileMenuBtn = document.createElement('button');
        mobileMenuBtn.className = 'mobile-menu-btn text-white p-2 rounded';
        mobileMenuBtn.style.position = 'fixed';
        mobileMenuBtn.style.top = '15px';
        mobileMenuBtn.style.left = '15px';
        mobileMenuBtn.style.zIndex = '1001';
        mobileMenuBtn.style.background = 'var(--primary-color)';
        mobileMenuBtn.style.border = 'none';
        mobileMenuBtn.style.display = 'none';
        mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';

        // Only show strictly on mobile via JS if CSS media query fails, but CSS handles it. 
        // We'll add it and let CSS control display.
        document.body.appendChild(mobileMenuBtn);

        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });

        // Responsive styles for button
        const style = document.createElement('style');
        style.textContent = `
            @media (max-width: 992px) {
                .mobile-menu-btn { display: block !important; }
                .sidebar-toggle { display: none; }
            }
        `;
        document.head.appendChild(style);

        // Tooltips
        const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltips.forEach(el => new bootstrap.Tooltip(el));

        // Toast Notification (Simplified for this page)
        window.showToast = function(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3 shadow-lg`;
            toast.style.zIndex = '9999';
            toast.innerHTML = `<i class="fas fa-info-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        };
    });

    // Copy Link Function
    async function copyLink(chatId) {
        try {
            const response = await fetch(`/admin/chats/${chatId}/link`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.error || `Server returned ${response.status}`);
            }

            const data = await response.json();

            if (data.error) {
                throw new Error(data.error);
            }

            navigator.clipboard.writeText(data.link);
            showToast('Link copied to clipboard!', 'success');
        } catch (error) {
            console.error('Error fetching link:', error);
            showToast('Failed to get link: ' + error.message, 'danger');
        }
    }
</script>
@endsection