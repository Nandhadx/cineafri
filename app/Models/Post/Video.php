<?php

namespace App\Models\Post;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'videos';

    protected $fillable = ['user_id', 'title', 'slug', 'type', 'description', 'running_time', 'film_format', 'url', 'writer', 'producer', 'director', 'company', 'editor', 'soundman', 'sound_post_or_design', 'composer', 'executive_producer', 'dop', 'is_inactive'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }
}
