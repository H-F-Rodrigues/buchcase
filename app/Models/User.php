<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',                 // User's full name
        'email',                // Unique email address
        'password',             // Hashed password (Bcrypt)
        'photo',                // Optional profile picture filename/path
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',             // Never expose the password hash
        'remember_token',       // Never expose the "remember me" token
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime', // Automatically cast to Carbon instance
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    /**
     * Define a one-to-many relationship: a user can have many books.
     *
     * @return HasMany
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'user_id');
    }

    public function setNameAttribute($value) {
        $this->attributes['name'] = strtoupper($value);
    }

    public function setEmailAttribute($value) {
        $this->attributes['email'] = strtolower($value);
    }

    public function setPasswordAttribute($value) {
        $this->attributes['password'] = bcrypt($value);
    }

    public function setPhotoAttribute($value) {
        $this->attributes['photo'] = strtolower($value);
    }
}