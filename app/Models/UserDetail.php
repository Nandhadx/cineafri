<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $table = 'user_detail';

    protected $fillable = ['user_id', 'image', 'business_name', 'contact_name', 'skills', 'skill_level', 'services', 'resume', 'websites', 'preferred_project_type', 'country', 'address', 'city_or_province', 'postal_code', 'telephone', 'whatsapp', 'skype', 'facebook', 'instagram', 'linkedin', 'equipment', 'video_links', 'audio_links', 'graphic', 'dob', 'is_adult', 'guardian_name', 'guardian_dob', 'guardian_relation', 'guardian_address', 'guardian_telephone', 'guardian_email', 'guardian_passport', 'agent', 'agent_email', 'agent_telephone'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function followers()
    {
        return $this->hasMany(\App\Model\FollowUser::class);
    }

    public function following()
    {
        return $this->hasMany(\App\Model\FollowUser::class);
    }
}
