<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ChatComponent extends Component
{
    public $chat;
    public $chatUid;
    public $message;
    public $chatMessages = [];

    public function mount($chatUid)
    {
        $this->chatUid = $chatUid;
        $this->chat = \App\Models\Chat::where('chat_uid', $chatUid)->firstOrFail();

        // check access
        if (!$this->chat->users->contains(auth()->id())) {
            abort(403);
        }

        $this->loadMessages();
    }

    public function loadMessages()
    {
        $this->chatMessages = $this->chat->messages()->with('user')->latest()->take(50)->get()->reverse()->values();
    }

    public function sendMessage()
    {
        $this->validate([
            'message' => 'required|string|max:1000',
        ]);

        $firebaseService = app(\App\Services\FirebaseChatService::class);

        // Send to Firebase
        $firebaseService->sendMessage($this->chat->firebase_chat_id, [
            'sender_id' => auth()->id(),
            'sender_name' => auth()->user()->name,
            'message' => $this->message,
            'type' => 'text'
        ]);

        // Save to Local DB (for history)
        $this->chat->messages()->create([
            'user_id' => auth()->id(),
            'message' => $this->message,
            'is_read' => false,
        ]);

        $this->message = '';
        $this->loadMessages();
    }

    public function render()
    {
        return view('livewire.chat-component')
            ->extends('layouts.app')
            ->section('content');
    }
}
