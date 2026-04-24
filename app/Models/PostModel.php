<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $fillable = ['user_id', 'tittle', 'content', 'is_published'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeModel::class, 'post_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(CommentsModel::class, 'post_id');
    }

    public function likedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
