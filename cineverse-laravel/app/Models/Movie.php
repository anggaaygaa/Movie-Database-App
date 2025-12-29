<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'tmdb_id',
        'title',
        'overview',
        'poster_path',
        'backdrop_path',
        'release_date',
        'vote_average',
        'vote_count',
        'genre_ids',
    ];

    protected $casts = [
        'genre_ids' => 'array',
        'release_date' => 'date',
        'vote_average' => 'decimal:1',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'tmdb_id', 'tmdb_id');
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster_path 
            ? 'https://image.tmdb.org/t/p/w500' . $this->poster_path 
            : null;
    }

    public function getBackdropUrlAttribute()
    {
        return $this->backdrop_path 
            ? 'https://image.tmdb.org/t/p/w1280' . $this->backdrop_path 
            : null;
    }
}
