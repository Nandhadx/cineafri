<?php

namespace App\Models\Post;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CastingAudition extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'casting_and_auditions';

    protected $fillable = ['user_id', 'title', 'slug', 'description', 'synopsis', 'details', 'country', 'city', 'date', 'contact_name', 'contact_email', 'contact_telephone', 'director', 'company', 'is_inactive'];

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
