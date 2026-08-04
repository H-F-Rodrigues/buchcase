<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',        // Title of the book
        'synopsis',    // Short summary (optional)
        'passage',     // A notable excerpt (optional)
        'review',      // User's personal review text (optional)
        'rating',      // Numeric rating (e.g., 4.5)
        'cover',       // Cover image filename/path (optional)
        'user_id',     // Foreign key linking to the owning user
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'rating'      => 'decimal:1', // Ensures rating is always returned with 1 decimal place
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Define the inverse of the one-to-many relationship: a book belongs to a user.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function setNameAttribute($value) {
        $this->attributes['name'] = mb_strtoupper($value, 'UTF-8');
    }

    public function setSynopsisAttribute($value) {
        $this->attributes['synopsis'] = ucfirst(strtolower($value));
    }
    
    public function setPassageAttribute($value) {
        $this->attributes['passage'] = ucfirst(strtolower($value));
    }

    public function setReviewAttribute($value) {
        $this->attributes['review'] = ucfirst(strtolower($value));
    }

    public function setRatingAttribute($value) {
        $this->attributes['rating'] = $value;
    }

    public function setCoverAttribute($value) {
        $this->attributes['cover'] = $value;
    }

    public function setUserIdAttribute($value) {
        $this->attributes['user_id'] = $value;
    }
}