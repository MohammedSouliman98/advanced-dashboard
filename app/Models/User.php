<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\permistions;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phoneNumber',
        'password',
        'gender',
        'typeOfWork',
        'country',
        'govenorty',
        'tuft',
        'localtion',
        'subscribed_at',
        'expired_at',
        'typeOfStation',
        'numberOfDevieces',
        'identification',
        'addedBy',
        'notes',
        'image'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime:Y-m-d',
            'subscribed_at' => 'datetime:Y-m-d',
            'expired_at' => 'datetime:Y-m-d',
            'password' => 'hashed',
        ];
    }

   
}
