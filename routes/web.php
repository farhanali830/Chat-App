<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Livewire\ChatComponent;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Chat routes
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chat/{chatUid}', ChatComponent::class)->name('chat.access');

    // Chat API routes
    Route::prefix('api')->group(function () {
        Route::get('/chat/{chat}/messages', [ChatController::class, 'getMessages']);
        Route::post('/chat/{chat}/send', [ChatController::class, 'sendMessage']);
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount']);
    });
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::put('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');

    // Chat management
    Route::get('/chats', [AdminController::class, 'chats'])->name('admin.chats');
    Route::get('/chats/create', [AdminController::class, 'createChatForm'])->name('admin.chats.create');
    Route::post('/chats', [AdminController::class, 'createChat'])->name('admin.chats.store');
    Route::get('/chats/{chat}/link', [AdminController::class, 'generateLink'])->name('admin.chats.link');
    Route::delete('/chats/{chat}', [AdminController::class, 'deleteChat'])->name('admin.chats.delete');
});
