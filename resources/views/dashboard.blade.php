@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-4 col-md-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold text-gradient">
                            <i class="fas fa-comments me-2"></i>My Chats
                        </h5>
                        <!-- Removed New Chat button -->
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="search-bar px-3 py-2 border-bottom">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Search chats...">
                        </div>
                    </div>
                    
                    <div class="chat-list">
                        @foreach(auth()->user()->chats as $chat)
                        @php
                            $otherUser = null;
                            foreach($chat->users as $user) {
                                if($user->id !== auth()->id()) {
                                    $otherUser = $user;
                                    break;
                                }
                            }
                        @endphp
                        
                        @if($otherUser)
                        <a href="{{ route('chat.access', $chat->chat_uid) }}"
                            class="chat-item d-flex align-items-center p-3 border-bottom hover-lift position-relative text-decoration-none">
                            <div class="position-relative me-3">
                                <img src="{{ $otherUser->getProfileImageUrl() ?? 'https://ui-avatars.com/api/?name=' . urlencode($otherUser->name) . '&background=667eea&color=fff' }}"
                                    class="rounded-circle border border-3 border-white shadow-sm"
                                    width="48"
                                    height="48"
                                    alt="{{ $otherUser->name }}"
                                    onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($otherUser->name) }}&background=667eea&color=fff'">
                                <div class="status-indicator bg-success"></div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-semibold text-dark">{{ $otherUser->name }}</h6>
                                    <small class="text-muted">
                                        @php
                                            // Format the last activity time
                                            $lastActivity = $chat->last_activity;
                                            if($lastActivity) {
                                                $date = \Carbon\Carbon::parse($lastActivity);
                                                if($date->isToday()) {
                                                    echo $date->format('h:i A');
                                                } elseif($date->isYesterday()) {
                                                    echo 'Yesterday';
                                                } else {
                                                    echo $date->format('M d');
                                                }
                                            } else {
                                                echo 'No activity';
                                            }
                                        @endphp
                                    </small>
                                </div>
                                <p class="mb-0 text-muted small text-truncate">
                                    {{ $chat->name ?? 'Private Chat' }}
                                </p>
                            </div>
                            @php
                                // Calculate unread count - you might need to implement this
                                $unreadCount = 0; // Default to 0
                                // If you have a method to get unread messages, use it here
                                // $unreadCount = $chat->unreadCount(auth()->id()) ?? 0;
                            @endphp
                            @if($unreadCount > 0)
                            <span class="badge bg-primary rounded-pill ms-2 pulse">
                                {{ $unreadCount }}
                            </span>
                            @endif
                        </a>
                        @endif
                        @endforeach
                        
                        @if(auth()->user()->chats->isEmpty())
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-comment-slash text-muted fa-3x"></i>
                            </div>
                            <p class="text-muted mb-0">No chats yet</p>
                            <small class="text-muted">Start a conversation!</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-xl-9 col-lg-8 col-md-7">
            <div class="row">
                <!-- Welcome Card -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden mb-4">
                        <div class="card-body p-0">
                            <div class="row align-items-center">
                                <div class="col-md-8 p-4">
                                    <h4 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h4>
                                    <p class="text-muted mb-4">Select a chat from the sidebar to start messaging.</p>
                                    
                                    <div class="d-flex flex-wrap gap-2">
                                        <!-- Removed New Chat and Create Group buttons -->
                                        
                                        @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger">
                                            <i class="fas fa-crown me-2"></i>Admin Panel
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4 d-none d-md-block">
                                    <div class="position-relative h-100">
                                        <div class="position-absolute top-0 end-0 w-100 h-100 bg-gradient-primary opacity-10"></div>
                                        <div class="position-relative p-4 text-center">
                                            <i class="fas fa-comments fa-6x text-primary opacity-25"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-muted text-uppercase small">Total Chats</h6>
                                    <h3 class="fw-bold mb-0">{{ auth()->user()->chats->count() }}</h3>
                                </div>
                                <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-comments"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-success small">
                                    <i class="fas fa-arrow-up me-1"></i>Active
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-muted text-uppercase small">Chat Types</h6>
                                    <h3 class="fw-bold mb-0">
                                        @php
                                            $privateChats = auth()->user()->chats->where('type', 'private')->count();
                                            $groupChats = auth()->user()->chats->where('type', 'group')->count();
                                            echo $privateChats . '/' . $groupChats;
                                        @endphp
                                    </h3>
                                </div>
                                <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted small">Private / Group</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-muted text-uppercase small">Recent Activity</h6>
                                    <h3 class="fw-bold mb-0">
                                        @php
                                            $recentChats = auth()->user()->chats->where('last_activity', '>=', now()->subDays(7))->count();
                                            echo $recentChats;
                                        @endphp
                                    </h3>
                                </div>
                                <div class="icon-circle bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-bolt"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-success small">
                                    <i class="fas fa-history me-1"></i>Last 7 days
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Chats -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0 py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="fas fa-clock me-2"></i>Recent Chats
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $recentChats = auth()->user()->chats->sortByDesc('last_activity')->take(5);
                            @endphp
                            
                            @if($recentChats->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Chat</th>
                                            <th>Type</th>
                                            <th>Last Activity</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentChats as $chat)
                                        @php
                                            $otherUser = null;
                                            foreach($chat->users as $user) {
                                                if($user->id !== auth()->id()) {
                                                    $otherUser = $user;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $otherUser->getProfileImageUrl() ?? 'https://ui-avatars.com/api/?name=' . urlencode($otherUser->name) . '&background=667eea&color=fff' }}"
                                                        class="rounded-circle me-2"
                                                        width="32"
                                                        height="32"
                                                        alt="{{ $otherUser->name }}"
                                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($otherUser->name) }}&background=667eea&color=fff'">
                                                    <div>
                                                        <div class="fw-semibold">{{ $otherUser->name }}</div>
                                                        <small class="text-muted">{{ $chat->name ?? 'Private Chat' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $chat->type === 'private' ? 'primary' : 'success' }}">
                                                    {{ ucfirst($chat->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($chat->last_activity)
                                                {{ \Carbon\Carbon::parse($chat->last_activity)->diffForHumans() }}
                                                @else
                                                <span class="text-muted">Never</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($chat->is_active)
                                                <span class="badge bg-success">Active</span>
                                                @else
                                                <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No recent chats</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styles */
    :root {
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-warning: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --gradient-success: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .text-gradient {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .bg-gradient-primary {
        background: var(--gradient-primary);
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .chat-item {
        transition: all 0.2s ease;
        background: white;
    }

    .chat-item:hover {
        background: #f8f9fa;
    }

    .chat-item.active {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    }

    .status-indicator {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid white;
    }

    .status-indicator.bg-success {
        background-color: #28a745;
    }

    .status-indicator.bg-warning {
        background-color: #ffc107;
    }

    .status-indicator.bg-secondary {
        background-color: #6c757d;
    }

    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
        }
    }

    /* Scrollbar Styling */
    .chat-list {
        max-height: 500px;
        overflow-y: auto;
    }

    .chat-list::-webkit-scrollbar,
    .user-list::-webkit-scrollbar {
        width: 4px;
    }

    .chat-list::-webkit-scrollbar-track,
    .user-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .chat-list::-webkit-scrollbar-thumb,
    .user-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .chat-list::-webkit-scrollbar-thumb:hover,
    .user-list::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .chat-item {
            background: #2d3748;
            border-color: #4a5568 !important;
        }

        .chat-item:hover {
            background: #4a5568;
        }

        .chat-item.active {
            background: rgba(102, 126, 234, 0.2);
        }

        .hover-lift:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3) !important;
        }
        
        .text-dark {
            color: #f8f9fa !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade-in animation to cards
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(10px)';
            setTimeout(() => {
                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 50);
        });

        // Mark chat as active on click
        const chatItems = document.querySelectorAll('.chat-item');
        chatItems.forEach(item => {
            item.addEventListener('click', function() {
                chatItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Highlight current page in sidebar
        const currentUrl = window.location.pathname;
        chatItems.forEach(item => {
            if (item.href && item.href.includes(currentUrl)) {
                item.classList.add('active');
            }
        });
    });
</script>
@endsection