<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ChatInvite extends Model
{
    protected $fillable = [
        'chat_id',
        'invited_by',
        'user_id',
        'email',
        'token',
        'status',
        'expires_at'
    ];

    // Relationships
    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    // Helper Methods
    public function generateToken()
    {
        do {
            $token = Str::random(60);
        } while (self::where('token', $token)->exists());

        return $token;
    }
}
