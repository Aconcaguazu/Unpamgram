<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    protected $fillable = ['user_id', 'media_path', 'media_type', 'caption', 'likes_count'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'reel_likes')->withTimestamps();
    }

    public function isLikedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->likes->contains('id', $user->id);
    }
}