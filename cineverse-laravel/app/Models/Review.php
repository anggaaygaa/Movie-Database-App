<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tmdb_id',
        'movie_title',
        'rating',
        'content',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getAverageRating($tmdbId)
    {
        return static::where('tmdb_id', $tmdbId)->avg('rating');
    }

    public static function getReviewCount($tmdbId)
    {
        return static::where('tmdb_id', $tmdbId)->count();
    }
}
