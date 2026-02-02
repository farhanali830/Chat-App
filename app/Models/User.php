<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'firebase_uid',
        'role',
        'profile_image',
        'is_active',
        'last_seen'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'last_seen' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function chats()
    {
        return $this->belongsToMany(Chat::class)
            ->withPivot(['is_admin', 'has_access', 'joined_at', 'last_read']);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function sentInvites()
    {
        return $this->hasMany(ChatInvite::class, 'invited_by');
    }

    // Helper Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOnline()
    {
        return $this->last_seen && $this->last_seen->diffInMinutes(now()) < 5;
    }

    public function getProfileImageUrl()
    {
        if ($this->profile_image) {
            return asset('storage/profile_images/' . $this->profile_image);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }
}
