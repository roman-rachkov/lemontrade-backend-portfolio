<?php

namespace App\Models;

use App\Jobs\CreateUser;
use Orchid\Platform\Models\User as Authenticatable;
use App\Jobs\CreateMinerCabinet;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements MustVerifyEmail, JWTSubject
{

    use Notifiable, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'permissions',
        'email',
        'password',
        'first_name',
        'last_name',
        'birthday',
        'birth_place',
        'phone',
        'phone_code',
        'inn',
        'verified',
        'post_index',
        'country',
        'state',
        'city',
        'street',
        'house',
        'building',
        'appartaments',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'permissions',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'permissions' => 'array',
        'email_verified_at' => 'datetime',
    ];

    /**
     * The attributes for which you can use filters in url.
     *
     * @var array
     */
    protected $allowedFilters = [
        'id',
        'name',
        'email',
        'permissions',
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var array
     */
    protected $allowedSorts = [
        'id',
        'name',
        'email',
        'updated_at',
        'created_at',
    ];

    // NDA: referral-based routing and creation hooks omitted.

    public function getFullNameAttribute()
    {
        return $this->verified ? $this->first_name . ' ' . $this->last_name : 'Гость';
    }

    // NDA: referral links and relationships omitted.
    public function miner()
    {
        return $this->hasOne(Miner::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

}