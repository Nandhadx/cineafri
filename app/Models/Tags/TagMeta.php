<?php

namespace App\Models\Tags;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagMeta extends Model
{
    use HasFactory;

    protected $table = 'tag_meta';

    protected $fillable = ['tag_id', 'user_id', 'section'];

    public function tag()
    {
        return $this->belongsTo('App\Models\Tags\Tag', 'tag_id', 'id');
    }
}
