<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tmdb_id',
        'title',
        'poster_path',
        'vote_average',
        'release_year',
    ];

    protected $casts = [
        'vote_average' => 'decimal:1',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster_path 
            ? 'https://image.tmdb.org/t/p/w500' . $this->poster_path 
            : null;
    }
}
