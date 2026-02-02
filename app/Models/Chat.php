<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Chat extends Model
{
    protected $fillable = [
        'firebase_chat_id',
        'chat_uid',
        'name',
        'type',
        'is_active',
        'last_activity'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_activity' => 'datetime'
    ];

    // Relationships
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['is_admin', 'has_access', 'joined_at', 'last_read']);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Helper Methods
    public function generateChatUid()
    {
        do {
            $uid = Str::random(32);
        } while (self::where('chat_uid', $uid)->exists());

        return $uid;
    }

    public function getChatLink()
    {
        return route('chat.access', $this->chat_uid);
    }

    public function otherUser($currentUserId)
    {
        return $this->users()->where('user_id', '!=', $currentUserId)->first();
    }
    public function unreadCount($userId)
    {
        return $this->messages()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->count();
    }
}
