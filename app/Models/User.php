<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * User Model
 *
 * Represents a CampusConnect user (student, faculty, or admin).
 *
 * Current fields (Module 9):
 *   - id, name, email, password, student_id, created_at, updated_at
 *
 * Module 10 additions:
 *   - role (student, faculty, admin)
 *   - course, year_level, section
 *   - profile_photo
 *   - email_verified_at
 *
 * The HasApiTokens trait (from Sanctum) enables:
 *   - $user->createToken('name')    Create a new Bearer token
 *   - $user->tokens()               Access all tokens for the user
 *   - $user->currentAccessToken()   Get the token used in this request
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Only these fields can be set using User::create([...]).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'student_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * These fields will NEVER appear in JSON responses.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }
}
