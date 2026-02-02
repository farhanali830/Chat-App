@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card" style="height: 85vh; display: flex; flex-direction: column; padding: 0; overflow: hidden;">
        <!-- Chat Header -->
        <div class="chat-header" style="padding: 1rem; border-bottom: 1px solid var(--border-color); background: rgba(15, 23, 42, 0.8); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="margin: 0; font-size: 1.25rem;">{{ $chat->name }}</h2>
                <span style="font-size: 0.875rem; color: var(--text-muted);">
                    @foreach($chat->users as $u)
                    {{ $u->name }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </span>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Back</a>
        </div>

        <!-- Messages Area -->
        <div id="messages-container" style="flex: 1; overflow-y: auto; padding: 1rem; background: rgba(0, 0, 0, 0.2); display: flex; flex-direction: column; gap: 0.5rem;">
            <!-- Messages will be loaded here -->
            <div style="text-align: center; color: var(--text-muted); margin-top: 2rem;" id="loading-msg">Loading messages...</div>
        </div>

        <!-- Input Area -->
        <div class="chat-input" style="padding: 1rem; border-top: 1px solid var(--border-color); background: rgba(15, 23, 42, 0.8);">
            <form id="message-form" style="display: flex; gap: 1rem; align-items: center;">
                <label for="file-upload" style="cursor: pointer; color: var(--text-muted); padding: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                    </svg>
                </label>
                <input type="file" id="file-upload" name="file" style="display: none;">

                <input type="text" id="message-input" class="form-control" placeholder="Type a message..." style="flex: 1;">

                <button type="submit" class="btn btn-primary" id="send-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </form>
            <div id="file-preview" style="margin-top: 0.5rem; font-size: 0.875rem; color: var(--primary); display: none;"></div>
        </div>
    </div>
</div>

@push('scripts')
<script type="module">
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import {
        getFirestore,
        collection,
        doc,
        onSnapshot,
        query,
        orderBy,
        limit
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    // Re-using config from firebase.js logic, but importing directly for blade usage
    // Or we could try to import from the local file if Vite handles it, putting duplicate config here for safety/simplicity in this step
    const firebaseConfig = {
        apiKey: "AIzaSyA9Xi_HKqZ0qiy4DsIqgI6QTLSNIQYV850",
        authDomain: "chatapp-636ed.firebaseapp.com",
        projectId: "chatapp-636ed",
        storageBucket: "chatapp-636ed.firebasestorage.app",
        messagingSenderId: "297310626317",
        appId: "1:297310626317:web:93bd04464465fd8c116b44"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    const chatId = "{{ $chat->firebase_chat_id }}";
    const currentUserId = "{{ Auth::user()->firebase_uid }}";
    const laravelChatId = "{{ $chat->id }}";

    const messagesContainer = document.getElementById('messages-container');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    const fileUpload = document.getElementById('file-upload');
    const filePreview = document.getElementById('file-preview');
    const sendBtn = document.getElementById('send-btn');
    const loadingMsg = document.getElementById('loading-msg');

    // file selection
    fileUpload.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            filePreview.textContent = `Selected: ${e.target.files[0].name}`;
            filePreview.style.display = 'block';
        }
    });

    // Listen for messages
    const q = query(
        collection(db, "chats", chatId, "messages"),
        orderBy("timestamp", "desc"),
        limit(50)
    );

    onSnapshot(q, (snapshot) => {
        if (loadingMsg) loadingMsg.style.display = 'none';

        const messages = [];
        snapshot.forEach((doc) => {
            messages.push(doc.data());
        });

        // Reverse to show oldest first (top)
        messages.reverse();
        renderMessages(messages);
    });

    function renderMessages(messages) {
        messagesContainer.innerHTML = '';
        messages.forEach(msg => {
            const isMe = msg.sender_id === currentUserId;
            const div = document.createElement('div');
            div.className = `message ${isMe ? 'message-me' : 'message-other'}`;

            let content = '';
            if (msg.type === 'text') {
                content = `<p>${escapeHtml(msg.message)}</p>`;
            } else {
                if (msg.message === 'Shared a file') {
                    // Check file type helper (simplified)
                    let fileLink = `<a href="${msg.file_url}" target="_blank" style="color: white; text-decoration: underline;">${escapeHtml(msg.file_name)}</a>`;
                    if (msg.type === 'image') {
                        fileLink = `<img src="${msg.file_url}" alt="Image" style="max-width: 200px; border-radius: 0.5rem;">`;
                    }
                    content = `${fileLink}`;
                } else {
                    content = `<p>${escapeHtml(msg.message)}</p>`; // Fallback
                }
            }

            // Timestamp (local)
            // const time = msg.timestamp ? new Date(msg.timestamp.seconds * 1000).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : '...';

            div.innerHTML = `
                <div class="message-content">
                    ${!isMe ? `<small style="display:block; color: #ccc; margin-bottom: 2px;">${escapeHtml(msg.sender_name)}</small>` : ''}
                    ${content}
                </div>
            `;
            messagesContainer.appendChild(div);
        });

        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&")
            .replace(/</g, "<")
            .replace(/>/g, ">")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Send Message
    messageForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const text = messageInput.value.trim();
        const file = fileUpload.files[0];

        if (!text && !file) return;

        // Disable input
        messageInput.disabled = true;
        sendBtn.disabled = true;

        const formData = new FormData();
        if (text) formData.append('message', text);
        if (file) formData.append('file', file);

        try {
            const response = await fetch(`/api/chat/${laravelChatId}/messages`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            if (!response.ok) throw new Error('Failed to send');

            // Reset form
            messageInput.value = '';
            fileUpload.value = '';
            filePreview.style.display = 'none';

        } catch (error) {
            console.error(error);
            alert('Error sending message');
        } finally {
            messageInput.disabled = false;
            sendBtn.disabled = false;
            messageInput.focus();
        }
    });
</script>

<style>
    .message {
        display: flex;
        margin-bottom: 0.5rem;
    }

    .message-me {
        justify-content: flex-end;
    }

    .message-other {
        justify-content: flex-start;
    }

    .message-content {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        position: relative;
    }

    .message-me .message-content {
        background: var(--primary);
        color: white;
        border-bottom-right-radius: 0.25rem;
    }

    .message-other .message-content {
        background: rgba(255, 255, 255, 0.1);
        color: var(--text-color);
        border-bottom-left-radius: 0.25rem;
    }
</style>
@endsection