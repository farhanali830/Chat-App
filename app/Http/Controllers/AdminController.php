<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Chat;
use App\Models\ChatInvite;
use App\Services\FirebaseChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseChatService $firebaseService)
    {
        $this->middleware('auth');
        $this->middleware('admin');
        $this->firebaseService = $firebaseService;
    }

    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_chats' => Chat::count(),
            'active_chats' => Chat::where('is_active', true)->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentChats = Chat::with('users')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentChats'));
    }

    /**
     * Show all users
     */
    public function users()
    {
        $users = User::paginate(20);
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $totalChats = Chat::count();
        $adminUsers = User::where('role', 'admin')->count();
        $newUsersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();

        return view('admin.users.index', compact('users', 'totalUsers', 'activeUsers', 'totalChats', 'adminUsers', 'newUsersThisMonth'));
    }

    /**
     * Create new user
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user',
        ]);

        try {
            $firebaseUid = null;
            try {
                // Create in Firebase
                $firebaseUid = $this->firebaseService->createFirebaseUser([
                    'email' => $request->email,
                    'password' => $request->password,
                    'name' => $request->name,
                ]);
            } catch (\Exception $e) {
                // Log the error or handle it (optional)
                // Proceed to create local user without firebase_uid
            }

            // Create in Laravel
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'firebase_uid' => $firebaseUid,
                'role' => $request->role,
                'is_active' => true,
            ]);

            $message = 'User created successfully!';
            if (!$firebaseUid) {
                $message .= ' (Local only - Firebase sync failed)';
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    /**
     * Show create chat form
     */
    public function createChatForm()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.chats.create', compact('users'));
    }

    /**
     * Create new chat
     */
    public function createChat(Request $request)
    {
        $request->validate([
            'user1_id' => 'required|exists:users,id',
            'user2_id' => 'required|exists:users,id|different:user1_id',
            'chat_name' => 'nullable|string|max:255'
        ]);

        try {
            $user1 = User::find($request->user1_id);
            $user2 = User::find($request->user2_id);

            // Generate IDs
            $firebaseChatId = 'chat_' . uniqid();
            $chatUid = (new Chat)->generateChatUid();

            // Create in Firebase
            $this->firebaseService->createChatRoom($firebaseChatId, [
                $user1->firebase_uid,
                $user2->firebase_uid
            ]);

            // Create in Laravel
            $chat = Chat::create([
                'firebase_chat_id' => $firebaseChatId,
                'chat_uid' => $chatUid,
                'name' => $request->chat_name ?: "Chat between {$user1->name} and {$user2->name}",
                'type' => 'private',
                'is_active' => true,
                'last_activity' => now(),
            ]);

            // Attach users
            $chat->users()->attach([
                $user1->id => ['is_admin' => false, 'has_access' => true],
                $user2->id => ['is_admin' => false, 'has_access' => true]
            ]);

            // Create invite
            $invite = ChatInvite::create([
                'chat_id' => $chat->id,
                'invited_by' => auth()->id(),
                'email' => $user2->email,
                'token' => (new ChatInvite)->generateToken(),
                'status' => 'pending',
                'expires_at' => now()->addDays(7),
            ]);

            return redirect()->route('admin.chats')->with('success', 'Chat created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create chat: ' . $e->getMessage());
        }
    }

    /**
     * Show all chats
     */
    public function chats()
    {
        $chats = Chat::with('users')->latest()->paginate(20);
        return view('admin.chats.index', compact('chats'));
    }

    /**
     * Generate chat link
     */
    public function generateLink($chatId)
    {
        try {
            \Illuminate\Support\Facades\Log::info("Generating link for chat ID: " . $chatId);
            $chat = Chat::findOrFail($chatId);
            $link = $chat->getChatLink();
            \Illuminate\Support\Facades\Log::info("Link generated: " . $link);
            return response()->json(['link' => $link]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error generating link: " . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete chat
     */
    public function deleteChat($chatId)
    {
        $chat = Chat::findOrFail($chatId);

        // Delete from Firebase
        // Note: You may want to add deleteChat method to FirebaseChatService

        // Delete from Laravel
        $chat->delete();

        return redirect()->back()->with('success', 'Chat deleted successfully!');
    }

    /**
     * Toggle user status
     */
    public function toggleUserStatus($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['is_active' => !$user->is_active]);

        return redirect()->back()->with('success', 'User status updated!');
    }
}
