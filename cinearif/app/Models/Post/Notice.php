<?php

namespace App\Models\Post;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'notices';

    protected $fillable = ['user_id', 'topic', 'slug', 'category', 'country', 'city_or_province', 'description', 'contact_email', 'is_inactive'];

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
}
