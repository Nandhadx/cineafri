<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUser extends Model
{
    use HasFactory;

    protected $table = 'follow_users';

    protected $fillable = ['follower_id', 'following_id'];

    public function followerData()
    {
        return $this->belongsTo(\App\Models\User::class, 'follower_id', 'id');
    }

    public function followerDetail()
    {
        return $this->belongsTo(\App\Models\UserDetail::class, 'follower_id', 'user_id');
    }

    public function followingData()
    {
        return $this->belongsTo(\App\Models\User::class, 'following_id', 'id');
    }

    public function followingDetail()
    {
        return $this->belongsTo(\App\Models\UserDetail::class, 'following_id', 'user_id');
    }
}
