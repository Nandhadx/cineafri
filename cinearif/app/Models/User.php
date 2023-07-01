<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'is_admin',
        'is_staff',
        'password',
        'is_company',
        'is_inactive',
        'is_visible',
        'text',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function detail()
    {
        return $this->hasOne(\App\Models\UserDetail::class);
    }

    public function jobs()
    {
        return $this->hasMany(\App\Models\Post\FilmTvJobs::class);
    }

    public function auditions()
    {
        return $this->hasMany(\App\Models\Post\CastingAudition::class);
    }

    public function notices()
    {
        return $this->hasMany(\App\Models\Post\Notice::class);
    }

    public function videos()
    {
        return $this->hasMany(\App\Models\Post\Video::class);
    }

    public function posts()
    {
        return $this->hasMany(\App\Models\Post\Community::class);
    }

    public function followers()
    {
        return $this->hasMany(\App\Model\FollowUser::class);
    }
}
