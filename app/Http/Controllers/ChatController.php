<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use App\Services\FirebaseChatService;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected $firebaseService;
    protected $fileService;

    public function __construct(FirebaseChatService $firebaseService, FileService $fileService)
    {
        $this->middleware('auth');
        $this->firebaseService = $firebaseService;
        $this->fileService = $fileService;
    }

    /**
     * Show user's chat list
     */
    public function index()
    {
        $user = Auth::user();
        $chats = $user->chats()->where('is_active', true)->get();

        return view('chats.index', compact('chats'));
    }

    /**
     * Access chat via shared link
     */
    public function access($chatUid)
    {
        $chat = Chat::where('chat_uid', $chatUid)->firstOrFail();

        // Check if user has access
        if (!$chat->users->contains(Auth::id())) {
            abort(403, 'You do not have access to this chat');
        }

        // Mark as read
        $this->firebaseService->markMessagesAsRead($chat->firebase_chat_id, Auth::user()->firebase_uid);

        return view('chats.show', compact('chat'));
    }

    /**
     * Get chat messages
     */
    public function getMessages($chatId)
    {
        $chat = Chat::findOrFail($chatId);

        // Check access
        if (!$chat->users->contains(Auth::id())) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Get messages from local database
        $messages = Message::where('chat_id', $chat->id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    /**
     * Send message
     */
    public function sendMessage(Request $request, $chatId)
    {
        $request->validate([
            'message' => 'required_without:file|string',
            'file' => 'nullable|file|max:10240', // 10MB
        ]);

        $chat = Chat::findOrFail($chatId);
        $user = Auth::user();

        // Check access
        if (!$chat->users->contains($user->id)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $messageData = [
                'sender_id' => $user->firebase_uid,
                'sender_name' => $user->name,
                'message' => $request->message ?? '',
                'type' => 'text',
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $upload = $this->fileService->uploadChatFile($file, $chat->id, $user->id);

                $messageData['type'] = $upload['type'];
                $messageData['file_url'] = $upload['url'];
                $messageData['file_name'] = $upload['name'];
                $messageData['file_size'] = $upload['size'];
                $messageData['message'] = 'Shared a file';
            }

            // Send to Firebase
            $firebaseMessageId = $this->firebaseService->sendMessage(
                $chat->firebase_chat_id,
                $messageData
            );

            // Save to local database
            Message::create([
                'chat_id' => $chat->id,
                'user_id' => $user->id,
                'firebase_message_id' => $firebaseMessageId,
                'message' => $messageData['message'],
                'type' => $messageData['type'],
                'file_url' => $messageData['file_url'] ?? null,
                'file_name' => $messageData['file_name'] ?? null,
                'file_size' => $messageData['file_size'] ?? null,
                'is_read' => false,
            ]);

            // Update chat last activity
            $chat->update(['last_activity' => now()]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get unread count
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        $chats = $user->chats;

        $totalUnread = 0;
        foreach ($chats as $chat) {
            $totalUnread += Message::where('chat_id', $chat->id)
                ->where('user_id', '!=', $user->id)
                ->where('is_read', false)
                ->count();
        }

        return response()->json(['unread_count' => $totalUnread]);
    }
}
