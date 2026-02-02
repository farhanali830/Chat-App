@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">My Chats</div>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @if($chats->count() > 0)
            @foreach($chats as $chat)
            <a href="{{ route('chat.access', $chat->chat_uid) }}" class="chat-item" style="display: block; padding: 1rem; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--border-color); border-radius: 0.5rem; transition: all 0.2s ease;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin: 0; font-size: 1.1rem; color: var(--text-color);">{{ $chat->name }}</h3>
                        <p style="margin: 0.25rem 0 0; color: var(--text-muted); font-size: 0.875rem;">
                            {{ $chat->last_message ?? 'No messages yet' }}
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: var(--text-muted);">
                            {{ $chat->last_activity ? \Carbon\Carbon::parse($chat->last_activity)->diffForHumans() : '' }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
            @else
            <div style="padding: 2rem; text-align: center; color: var(--text-muted);">
                you don't have any chats yet.
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .chat-item:hover {
        border-color: var(--primary);
        background: rgba(15, 23, 42, 0.7);
        transform: translateY(-2px);
    }
</style>
@endsection
