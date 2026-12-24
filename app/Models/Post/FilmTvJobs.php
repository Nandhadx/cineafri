<?php

namespace App\Models\Post;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilmTvJobs extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'film_jobs';

    protected $fillable = ['user_id', 'title', 'slug', 'description', 'synopsis', 'skill', 'other_skill_name', 'country', 'location', 'duration', 'start_date', 'end_date', 'fee_type', 'contact_name', 'contact_email', 'contact_telephone', 'show_email', 'show_tel', 'director', 'company', 'is_inactive'];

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
