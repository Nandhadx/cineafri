<?php

namespace App\Models\Post;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'community';

    protected $fillable = [
        'user_id', 'topic', 'slug', 'category', 'description', 'is_inactive',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'topic',
            ],
        ];
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function comment()
    {
        return $this->morphMany(\App\Models\Post\Comment::class, 'commentable')->whereNull('parent_id');
    }
}
