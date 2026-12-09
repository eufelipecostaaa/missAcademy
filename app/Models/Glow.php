<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Glow extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'message', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relacionamento com o usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
{
    return $this->belongsToMany(User::class, 'glow_likes')->withTimestamps();
}

public function isLikedBy(User $user)
{
    return $this->likes()->where('user_id', $user->id)->exists();
}
}
