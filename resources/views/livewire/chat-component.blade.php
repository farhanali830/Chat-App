<div class="chat-app-container">
    <div class="chat-wrapper">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="header-left">
                <button class="back-button" onclick="window.history.back()">
                    <i class="icon-arrow-left"></i>
                </button>
                <div class="user-info">
                    <div class="user-avatar">
                        <img src="{{ $chat->otherUser(auth()->id())->getProfileImageUrl() }}" 
                             alt="{{ $chat->name ?: $chat->otherUser(auth()->id())->name }}"
                             class="avatar-image"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTIwIDQwQzMxLjA0NTcgNDAgNDAgMzEuMDQ1NyA0MCAyMEM0MCA4Ljk1NDMgMzEuMDQ1NyAwIDIwIDBDOC45NTQzIDAgMCA4Ljk1NDMgMCAyMEMwIDMxLjMDQzIDguOTU0MyA0MCAyMCA0MFoiIGZpbGw9IiM2MzY2ZjEiLz4KPHBhdGggZD0iTTIwIDE4QzIyLjIwOTEgMTggMjQgMTYuMjA5MSAyNCAxNEMyNCAxMS43OTA5IDIyLjIwOTEgMTAgMjAgMTBDMTcuNzkwOSAxMCAxNiAxMS43OTA5IDE2IDE0QzE2IDE2LjIwOTEgMTcuNzkwOSAxOCAyMCAxOFoiIGZpbGw9IndoaXRlIi8+CjxwYXRoIGQ9Ik0yNiAyNEMyNiAyNi4yMDkxIDIzLjMwMzMgMjggMjAgMjhDMTYuNjk2NyAyOCAxNCAyNi4yMDkxIDE0IDI0QzE0IDIxLjc5MDkgMTYuNjk2NyAyMCAyMCAyMEMyMy4zMDMzIDIwIDI2IDIxLjc5MDkgMjYgMjRaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K'">
                    </div>
                    <div class="user-details">
                        <h2 class="user-name">
                            {{ $chat->name ?: $chat->otherUser(auth()->id())->name }}
                        </h2>
                        <div class="user-status">
                            <span class="status-indicator {{ $chat->otherUser(auth()->id())->is_active ? 'online' : 'offline' }}"></span>
                            <span class="status-text">
                                {{ $chat->otherUser(auth()->id())->is_active ? 'Online' : 'Offline' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <button class="header-action" title="More options">
                    <i class="icon-more"></i>
                </button>
            </div>
        </div>

        <!-- Chat Messages Area -->
        <div class="chat-messages" id="chat-messages" wire:poll.2s="loadMessages">
            <div class="messages-container">
                @if($chatMessages->count() > 0)
                    @foreach($chatMessages as $msg)
                        <div class="message-wrapper {{ $msg->user_id == auth()->id() ? 'outgoing' : 'incoming' }}">
                            <div class="message-bubble {{ $msg->user_id == auth()->id() ? 'sent' : 'received' }}">
                                <div class="message-content">
                                    <p class="message-text">{{ $msg->message }}</p>
                                </div>
                                <div class="message-meta">
                                    <span class="message-time">
                                        {{ $msg->created_at->format('H:i') }}
                                    </span>
                                    @if($msg->user_id == auth()->id())
                                        <span class="message-status">
                                            <i class="icon-check"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-chat">
                        <div class="empty-icon">
                            <i class="icon-chat"></i>
                        </div>
                        <h3 class="empty-title">Start a conversation</h3>
                        <p class="empty-description">
                            Send your first message to begin chatting
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Message Input -->
        <div class="chat-input-container">
            <form wire:submit.prevent="sendMessage" class="message-form">
                <div class="input-wrapper">
                    <button type="button" class="input-action" title="Attach file">
                        <i class="icon-attach"></i>
                    </button>
                    <input type="text" 
                           class="message-input" 
                           placeholder="Type a message..."
                           wire:model.defer="message"
                           aria-label="Type your message">
                    <button type="button" class="input-action" title="Emoji">
                        <i class="icon-emoji"></i>
                    </button>
                </div>
                <button type="submit" class="send-button" {{ empty($message) ? 'disabled' : '' }}>
                    <i class="icon-send"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
:root {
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
    --online-color: #10b981;
    --offline-color: #64748b;
    --sent-bg: #6366f1;
    --sent-text: #ffffff;
    --received-bg: #334155;
    --received-text: #f1f5f9;
    --border-radius: 12px;
    --border-radius-sm: 8px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
    --transition: all 0.2s ease;
}

.chat-app-container {
    height: 100vh;
    background: var(--background-color);
    display: flex;
    flex-direction: column;
}

.chat-wrapper {
    display: flex;
    flex-direction: column;
    height: 100%;
    max-width: 1000px;
    margin: 0 auto;
    width: 100%;
}

/* Chat Header */
.chat-header {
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

.back-button {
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
    transition: var(--transition);
}

.back-button:hover {
    background: var(--surface-hover);
}

.user-info {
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

.avatar-image {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border-color);
}

.user-details {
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

.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-indicator.online {
    background: var(--online-color);
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
}

.status-indicator.offline {
    background: var(--offline-color);
}

.status-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.header-right {
    flex-shrink: 0;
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
    transition: var(--transition);
}

.header-action:hover {
    background: var(--surface-hover);
}

/* Chat Messages Area */
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1.5rem;
    background: var(--background-color);
    background-image: 
        radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(16, 185, 129, 0.05) 0%, transparent 50%);
}

.messages-container {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    max-width: 800px;
    margin: 0 auto;
}

.message-wrapper {
    display: flex;
    animation: fadeIn 0.3s ease;
}

.message-wrapper.outgoing {
    justify-content: flex-end;
}

.message-wrapper.incoming {
    justify-content: flex-start;
}

.message-bubble {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: var(--border-radius);
    position: relative;
    word-wrap: break-word;
}

.message-bubble.sent {
    background: var(--sent-bg);
    color: var(--sent-text);
    border-bottom-right-radius: 4px;
}

.message-bubble.received {
    background: var(--received-bg);
    color: var(--received-text);
    border-bottom-left-radius: 4px;
}

.message-content {
    margin-bottom: 0.25rem;
}

.message-text {
    margin: 0;
    line-height: 1.5;
    font-size: 0.9375rem;
}

.message-meta {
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
}

/* Chat Input */
.chat-input-container {
    padding: 1rem 1.5rem;
    background: var(--surface-color);
    border-top: 1px solid var(--border-color);
    position: sticky;
    bottom: 0;
    z-index: 100;
}

.message-form {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    max-width: 800px;
    margin: 0 auto;
}

.input-wrapper {
    flex: 1;
    display: flex;
    align-items: center;
    background: var(--background-color);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 0.25rem 0.75rem;
    gap: 0.5rem;
    transition: var(--transition);
}

.input-wrapper:focus-within {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.input-action {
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
    transition: var(--transition);
}

.input-action:hover {
    color: var(--text-primary);
    background: var(--surface-hover);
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

.send-button {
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
    transition: var(--transition);
    flex-shrink: 0;
}

.send-button:hover:not(:disabled) {
    background: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.send-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Empty State */
.empty-chat {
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

.empty-description {
    font-size: 0.875rem;
    color: var(--text-secondary);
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

/* Custom Scrollbar */
.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: transparent;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

/* Icons */
.icon-arrow-left:before { content: "←"; }
.icon-more:before { content: "⋯"; }
.icon-check:before { content: "✓"; }
.icon-attach:before { content: "📎"; }
.icon-emoji:before { content: "😊"; }
.icon-send:before { content: "➤"; }
.icon-chat:before { content: "💬"; }

/* Responsive Design */
@media (max-width: 768px) {
    .chat-header {
        padding: 0.75rem 1rem;
    }
    
    .chat-messages {
        padding: 1rem;
    }
    
    .chat-input-container {
        padding: 0.75rem 1rem;
    }
    
    .message-bubble {
        max-width: 85%;
    }
    
    .message-form {
        gap: 0.5rem;
    }
    
    .send-button {
        width: 44px;
        height: 44px;
    }
}

/* Message Typing Indicator */
.typing-indicator {
    display: flex;
    gap: 4px;
    padding: 12px 16px;
    background: var(--received-bg);
    border-radius: var(--border-radius);
    border-bottom-left-radius: 4px;
    max-width: 120px;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: var(--text-secondary);
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-6px); }
}
</style>

<script>
// Auto-scroll to bottom of chat
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chat-messages');
    
    function scrollToBottom() {
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }
    
    // Initial scroll
    scrollToBottom();
    
    // Scroll on new messages (Livewire events)
    window.livewire.on('messageSent', () => {
        setTimeout(scrollToBottom, 100);
    });
    
    // Polling for new messages
    setInterval(scrollToBottom, 2100); // Slightly after wire:poll.2s
});

// Focus input on click
document.addEventListener('click', function(e) {
    if (e.target.closest('.chat-messages') || e.target.closest('.chat-header')) {
        document.querySelector('.message-input')?.focus();
    }
});
</script>