<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'birthdate',
        'gender',
        'image',
        'city_id',
        'hub_id',
        'verification_code', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
        'email_verified_at',
        'city_id',
    ];

    protected $appends = ['image_url'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset($this->image); 
        }
        return null;
    }

    public function orders() { 
        return $this->hasMany(Order::class, 'user_id', 'id'); 
    }
    
    public function internetAccount() { 
        return $this->hasMany(InternetAccount::class, 'user_id', 'id'); 
    }
    
    public function city() { 
        return $this->belongsTo(City::class, 'city_id', 'id'); 
    }
    
    public function contactRequests() { 
        return $this->morphMany(ContactRequest::class, 'actor', 'actor_type','actor_id','id'); 
    }
}