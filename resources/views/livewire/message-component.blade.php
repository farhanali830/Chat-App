<div class="message-component">
    <!-- Message Container -->
    <div class="message-container">
        <!-- Message Header -->
        <div class="message-header">
            <div class="header-left">
                @if($user->profile_image_url ?? false)
                <div class="user-avatar">
                    <img src="{{ $user->profile_image_url }}" 
                         alt="{{ $user->name ?? 'User' }}"
                         class="avatar-img"
                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiM2MzY2ZjEiLz4KPGNpcmNsZSBjeD0iMjAiIGN5PSIxNiIgcj0iNSIgZmlsbD0id2hpdGUiLz4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyOCIgcj0iNyIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg=='">
                </div>
                @endif
                <div class="user-info">
                    <h3 class="user-name">{{ $user->name ?? 'User' }}</h3>
                    @if(($user->is_online ?? false) || ($isOnline ?? false))
                    <div class="user-status online">
                        <span class="status-dot"></span>
                        <span class="status-text">Online</span>
                    </div>
                    @else
                    <div class="user-status">
                        <span class="status-dot offline"></span>
                        <span class="status-text">Last seen {{ $lastSeen ?? 'recently' }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="header-right">
                <button class="header-action" title="Search">
                    <i class="icon-search"></i>
                </button>
                <button class="header-action" title="Call">
                    <i class="icon-call"></i>
                </button>
                <button class="header-action" title="More options">
                    <i class="icon-more"></i>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="messages-area" id="messages-area" 
             wire:poll.2s="loadMessages"
             x-data="{ scrollToBottom() { this.$nextTick(() => { this.$el.scrollTop = this.$el.scrollHeight; }); } }"
             x-init="scrollToBottom()"
             @new-message.window="scrollToBottom()">
            
            <!-- Date Separator -->
            <div class="date-separator">
                <span class="separator-text">{{ $todayDate ?? 'Today' }}</span>
            </div>

            <!-- Messages List -->
            <div class="messages-list">
                @forelse($messages as $message)
                    <!-- Message Group -->
                    <div class="message-group {{ $message->is_sent ? 'sent-group' : 'received-group' }}">
                        
                        <!-- User Avatar (for received messages) -->
                        @if(!$message->is_sent && ($showAvatar ?? true))
                        <div class="message-avatar">
                            <img src="{{ $message->sender->profile_image_url ?? '' }}" 
                                 alt="{{ $message->sender->name ?? 'User' }}"
                                 class="group-avatar"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxNiIgcj0iMTYiIGZpbGw9IiM2MzY2ZjEiLz4KPGNpcmNsZSBjeD0iMTYiIGN5PSIxMiIgcj0iNCIgZmlsbD0id2hpdGUiLz4KPGNpcmNsZSBjeD0iMTYiIGN5PSIyMiIgcj0iNiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg=='">
                        </div>
                        @endif

                        <!-- Message Content -->
                        <div class="group-content">
                            <!-- Individual Message -->
                            <div class="message-item {{ $message->is_sent ? 'sent' : 'received' }}"
                                 data-message-id="{{ $message->id }}">
                                
                                <!-- Message Bubble -->
                                <div class="message-bubble">
                                    <div class="message-text">
                                        {{ $message->content }}
                                    </div>
                                    
                                    <!-- Message Info -->
                                    <div class="message-info">
                                        <span class="message-time">
                                            {{ $message->created_at->format('H:i') }}
                                        </span>
                                        
                                        <!-- Message Status (for sent messages) -->
                                        @if($message->is_sent)
                                        <span class="message-status">
                                            @if($message->read_at)
                                            <i class="icon-double-check read"></i>
                                            @elseif($message->delivered_at)
                                            <i class="icon-double-check"></i>
                                            @else
                                            <i class="icon-check"></i>
                                            @endif
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Message Actions -->
                                <div class="message-actions">
                                    <button class="action-btn" title="Reply">
                                        <i class="icon-reply"></i>
                                    </button>
                                    <button class="action-btn" title="Copy">
                                        <i class="icon-copy"></i>
                                    </button>
                                    <button class="action-btn" title="Delete">
                                        <i class="icon-delete"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="empty-messages">
                        <div class="empty-icon">
                            <i class="icon-message"></i>
                        </div>
                        <h3 class="empty-title">No messages yet</h3>
                        <p class="empty-text">
                            Start a conversation by sending your first message
                        </p>
                    </div>
                @endforelse

                <!-- Typing Indicator -->
                @if($isTyping ?? false)
                <div class="typing-indicator">
                    <div class="typing-avatar">
                        <img src="{{ $typingUser->profile_image_url ?? '' }}" 
                             alt="{{ $typingUser->name ?? 'User' }}"
                             class="typing-avatar-img">
                    </div>
                    <div class="typing-bubble">
                        <div class="typing-dots">
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                        <span class="typing-text">typing...</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Message Input -->
        <div class="message-input-container">
            <form wire:submit.prevent="sendMessage" class="input-form">
                <!-- Input Actions -->
                <div class="input-actions">
                    <button type="button" class="action-btn attach-btn" title="Attach file">
                        <i class="icon-attach"></i>
                    </button>
                    <button type="button" class="action-btn emoji-btn" title="Emoji">
                        <i class="icon-emoji"></i>
                    </button>
                </div>

                <!-- Message Input -->
                <div class="input-wrapper">
                    <input type="text" 
                           class="message-input" 
                           placeholder="Type a message..."
                           wire:model.defer="newMessage"
                           wire:keydown.enter.prevent="sendMessage"
                           aria-label="Type your message"
                           x-ref="messageInput">
                    <div class="input-extra">
                        <!-- Voice Message Button -->
                        <button type="button" class="voice-btn" title="Voice message">
                            <i class="icon-mic"></i>
                        </button>
                    </div>
                </div>

                <!-- Send Button -->
                <button type="submit" 
                        class="send-btn {{ empty($newMessage) ? 'disabled' : '' }}"
                        title="Send message"
                        {{ empty($newMessage) ? 'disabled' : '' }}>
                    <i class="icon-send"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
:root {
    /* Theme Colors */
    --primary-color: #6366f1;
    --primary-hover: #4f46e5;
    --secondary-color: #64748b;
    --background-color: #0f172a;
    --surface-color: #1e293b;
    --surface-hover: #334155;
    --border-color: #334155;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --text-muted: #64748b;
    
    /* Message Colors */
    --sent-bg: #6366f1;
    --sent-text: #ffffff;
    --received-bg: #334155;
    --received-text: #f1f5f9;
    
    /* Status Colors */
    --online-color: #10b981;
    --offline-color: #64748b;
    --typing-color: #8b5cf6;
    
    /* UI Variables */
    --border-radius: 12px;
    --border-radius-sm: 8px;
    --border-radius-full: 9999px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
    --transition: all 0.3s ease;
    --transition-fast: all 0.2s ease;
}

.message-component {
    height: 100vh;
    background: var(--background-color);
    display: flex;
    flex-direction: column;
}

.message-container {
    display: flex;
    flex-direction: column;
    height: 100%;
    max-width: 1000px;
    margin: 0 auto;
    width: 100%;
}

/* Header Styles */
.message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: var(--surface-color);
    border-bottom: 1px solid var(--border-color);
    backdrop-filter: blur(10px);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
    min-width: 0;
}

.user-avatar {
    position: relative;
    flex-shrink: 0;
}

.avatar-img {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border-color);
}

.user-info {
    flex: 1;
    min-width: 0;
}

.user-name {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0 0 0.25rem 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-status.online .status-dot {
    background: var(--online-color);
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--offline-color);
}

.status-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.header-right {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.header-action {
    background: none;
    border: none;
    color: var(--text-primary);
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-fast);
}

.header-action:hover {
    background: var(--surface-hover);
}

/* Messages Area */
.messages-area {
    flex: 1;
    overflow-y: auto;
    padding: 1.5rem;
    background: var(--background-color);
    background-image: 
        radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(16, 185, 129, 0.05) 0%, transparent 50%);
}

/* Date Separator */
.date-separator {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 1.5rem 0;
    position: relative;
}

.date-separator::before {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    top: 50%;
    height: 1px;
    background: var(--border-color);
    z-index: 1;
}

.separator-text {
    background: var(--surface-color);
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius-full);
    font-size: 0.75rem;
    color: var(--text-secondary);
    z-index: 2;
    border: 1px solid var(--border-color);
}

/* Messages List */
.messages-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

/* Message Group */
.message-group {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 0.25rem;
}

.message-group.sent-group {
    flex-direction: row-reverse;
}

.message-avatar {
    align-self: flex-end;
    margin-bottom: 0.5rem;
    flex-shrink: 0;
}

.group-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border-color);
}

.group-content {
    max-width: 70%;
}

/* Message Item */
.message-item {
    margin-bottom: 0.25rem;
    position: relative;
}

.message-item.sent {
    display: flex;
    justify-content: flex-end;
}

.message-item.received {
    display: flex;
    justify-content: flex-start;
}

.message-item:hover .message-actions {
    opacity: 1;
    transform: translateY(0);
}

/* Message Bubble */
.message-bubble {
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius);
    position: relative;
    word-wrap: break-word;
    max-width: 100%;
}

.message-item.sent .message-bubble {
    background: var(--sent-bg);
    color: var(--sent-text);
    border-bottom-right-radius: 4px;
}

.message-item.received .message-bubble {
    background: var(--received-bg);
    color: var(--received-text);
    border-bottom-left-radius: 4px;
}

.message-text {
    font-size: 0.9375rem;
    line-height: 1.5;
    margin-bottom: 0.25rem;
}

/* Message Info */
.message-info {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.5rem;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.8;
}

.message-status {
    font-size: 0.75rem;
    display: flex;
    align-items: center;
}

.message-status .read {
    color: #34d399;
}

/* Message Actions */
.message-actions {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transition: var(--transition-fast);
}

.message-item.sent .message-actions {
    right: calc(100% + 0.5rem);
}

.message-item.received .message-actions {
    left: calc(100% + 0.5rem);
}

.action-btn {
    background: var(--surface-color);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition-fast);
    font-size: 0.875rem;
}

.action-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: scale(1.1);
}

/* Typing Indicator */
.typing-indicator {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0.5rem 0;
    animation: slideIn 0.3s ease;
}

.typing-avatar {
    flex-shrink: 0;
}

.typing-avatar-img {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
}

.typing-bubble {
    background: var(--received-bg);
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius);
    border-bottom-left-radius: 4px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.typing-dots {
    display: flex;
    gap: 0.25rem;
}

.typing-dots .dot {
    width: 8px;
    height: 8px;
    background: var(--typing-color);
    border-radius: 50%;
    animation: typingDot 1.4s infinite;
}

.typing-dots .dot:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-dots .dot:nth-child(3) {
    animation-delay: 0.4s;
}

.typing-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

/* Empty State */
.empty-messages {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-muted);
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.5;
}

.empty-title {
    font-size: 1.25rem;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.empty-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

/* Message Input */
.message-input-container {
    padding: 1rem 1.5rem;
    background: var(--surface-color);
    border-top: 1px solid var(--border-color);
    position: sticky;
    bottom: 0;
    z-index: 100;
}

.input-form {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    max-width: 800px;
    margin: 0 auto;
}

.input-actions {
    display: flex;
    gap: 0.25rem;
}

.attach-btn,
.emoji-btn {
    background: none;
    border: none;
    color: var(--text-secondary);
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-fast);
}

.attach-btn:hover,
.emoji-btn:hover {
    color: var(--text-primary);
    background: var(--surface-hover);
}

.input-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    background: var(--background-color);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 0.25rem 0.75rem;
    transition: var(--transition-fast);
}

.input-wrapper:focus-within {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.message-input {
    flex: 1;
    background: none;
    border: none;
    color: var(--text-primary);
    font-size: 0.9375rem;
    padding: 0.75rem 0;
    outline: none;
    min-width: 0;
}

.message-input::placeholder {
    color: var(--text-muted);
}

.input-extra {
    display: flex;
    align-items: center;
}

.voice-btn {
    background: none;
    border: none;
    color: var(--text-secondary);
    font-size: 1.25rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-fast);
}

.voice-btn:hover {
    color: var(--text-primary);
    background: var(--surface-hover);
}

.send-btn {
    background: var(--primary-color);
    color: white;
    border: none;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    transition: var(--transition-fast);
    flex-shrink: 0;
}

.send-btn:hover:not(.disabled) {
    background: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.send-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes typingDot {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-6px); }
}

/* Custom Scrollbar */
.messages-area::-webkit-scrollbar {
    width: 6px;
}

.messages-area::-webkit-scrollbar-track {
    background: transparent;
}

.messages-area::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 3px;
}

.messages-area::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

/* Icons */
.icon-search:before { content: "🔍"; }
.icon-call:before { content: "📞"; }
.icon-more:before { content: "⋯"; }
.icon-attach:before { content: "📎"; }
.icon-emoji:before { content: "😊"; }
.icon-mic:before { content: "🎤"; }
.icon-send:before { content: "➤"; }
.icon-check:before { content: "✓"; }
.icon-double-check:before { content: "✓✓"; }
.icon-reply:before { content: "↩"; }
.icon-copy:before { content: "📋"; }
.icon-delete:before { content: "🗑"; }
.icon-message:before { content: "💬"; }

/* Responsive Design */
@media (max-width: 768px) {
    .message-header {
        padding: 0.75rem 1rem;
    }
    
    .messages-area {
        padding: 1rem;
    }
    
    .message-input-container {
        padding: 0.75rem 1rem;
    }
    
    .group-content {
        max-width: 80%;
    }
    
    .input-form {
        gap: 0.5rem;
    }
    
    .send-btn {
        width: 44px;
        height: 44px;
    }
    
    .message-actions {
        display: none; /* Hide on mobile for better UX */
    }
    
    .message-item:hover .message-actions {
        display: flex; /* Show on hover/click if needed */
    }
}

/* Message Animation for New Messages */
@keyframes messageAppear {
    from {
        opacity: 0;
        transform: scale(0.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.message-item:last-child {
    animation: messageAppear 0.3s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus input on load
    const messageInput = document.querySelector('.message-input');
    if (messageInput) {
        setTimeout(() => messageInput.focus(), 100);
    }
    
    // Handle Enter key for sending
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey && document.activeElement === messageInput) {
            e.preventDefault();
            const sendBtn = document.querySelector('.send-btn:not(.disabled)');
            if (sendBtn) {
                sendBtn.click();
            }
        }
    });
    
    // Message actions
    const messageItems = document.querySelectorAll('.message-item');
    
    messageItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            const actions = this.querySelector('.message-actions');
            if (actions) actions.style.opacity = '1';
        });
        
        item.addEventListener('mouseleave', function() {
            const actions = this.querySelector('.message-actions');
            if (actions) actions.style.opacity = '0';
        });
    });
    
    // Copy message functionality
    document.querySelectorAll('.action-btn[title="Copy"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const messageText = this.closest('.message-item').querySelector('.message-text').textContent;
            navigator.clipboard.writeText(messageText).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="icon-check"></i>';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    });
    
    // Handle Livewire events
    window.livewire.on('messageSent', () => {
        // Scroll to bottom is handled by Alpine.js
        if (messageInput) {
            messageInput.focus();
        }
    });
    
    window.livewire.on('messageReceived', () => {
        // Play notification sound if needed
        if (Notification.permission === 'granted') {
            new Notification('New Message', {
                body: 'You have a new message',
                icon: '/favicon.ico'
            });
        }
    });
});
</script>