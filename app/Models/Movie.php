<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'genre',
        'duration',
        'rating',
        'age_rating',
        'release_date',
        'synopsis',
        'poster_url',
        'banner_url',
        'trailer_url',
        'price',
        'is_popular',
        'is_showing',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'is_showing' => 'boolean',
        'rating'     => 'float',
        'price'      => 'float',
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
