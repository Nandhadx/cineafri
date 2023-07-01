<?php

namespace App\Models\Post;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function replies()
    {
        $this->hasMany(\App\Models\Post\Comment::class, 'parent_id');
    }

    public function commentable()
    {
        return $this->morphTo();
    }
}
