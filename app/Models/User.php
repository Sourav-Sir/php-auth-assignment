<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'mobile',
        'email',
        'profile_image',
        'password',
        'email_otp',
        'email_otp_generated_at',
        'email_otp_used',
        'mobile_otp',
        'mobile_otp_generated_at',
        'mobile_otp_used',
        'login_count',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_otp_generated_at' => 'datetime',
            'mobile_otp_generated_at' => 'datetime',
            'email_otp_used' => 'boolean',
            'mobile_otp_used' => 'boolean',
            'password' => 'hashed',
        ];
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