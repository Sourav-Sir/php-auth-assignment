<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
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

    /**
     * Hidden fields from API responses
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_otp',
        'mobile_otp',
    ];

    /**
     * Type casting
     */
    protected function casts(): array
    {
        return [
            'email_otp_generated_at' => 'datetime',
            'mobile_otp_generated_at' => 'datetime',
            'email_otp_used' => 'boolean',
            'mobile_otp_used' => 'boolean',
            'login_count' => 'integer',
            'password' => 'hashed',
        ];
    }

    /**
     * JWT Identifier
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Custom JWT Claims
     */
    public function getJWTCustomClaims()
    {
        return [
            'email' => $this->email,
        'mobile' => $this->mobile,
        ];
    }
}