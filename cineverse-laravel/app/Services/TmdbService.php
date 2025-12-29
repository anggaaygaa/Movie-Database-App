<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TmdbService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.tmdb.api_key');
        $this->baseUrl = config('services.tmdb.base_url', 'https://api.themoviedb.org/3');
    }

    protected function get($endpoint, $params = [])
    {
        $params['api_key'] = $this->apiKey;
        
        $cacheKey = 'tmdb_' . md5($endpoint . json_encode($params));
        
        return Cache::remember($cacheKey, 3600, function () use ($endpoint, $params) {
            $response = Http::get($this->baseUrl . $endpoint, $params);
            
            if ($response->successful()) {
                return $response->json();
            }
            
            return null;
        });
    }

    public function getTrending($timeWindow = 'week')
    {
        return $this->get("/trending/movie/{$timeWindow}");
    }

    public function searchMovies($query, $page = 1)
    {
        return $this->get('/search/movie', [
            'query' => $query,
            'page' => $page,
        ]);
    }

    public function getMovie($id)
    {
        return $this->get("/movie/{$id}");
    }

    public function getMoviesByGenre($genreId, $page = 1)
    {
        return $this->get('/discover/movie', [
            'with_genres' => $genreId,
            'sort_by' => 'popularity.desc',
            'page' => $page,
        ]);
    }

    public function getGenres()
    {
        return $this->get('/genre/movie/list');
    }

    public function getPopular($page = 1)
    {
        return $this->get('/movie/popular', ['page' => $page]);
    }

    public function getTopRated($page = 1)
    {
        return $this->get('/movie/top_rated', ['page' => $page]);
    }

    public function getUpcoming($page = 1)
    {
        return $this->get('/movie/upcoming', ['page' => $page]);
    }

    public function getNowPlaying($page = 1)
    {
        return $this->get('/movie/now_playing', ['page' => $page]);
    }

    public static function getPosterUrl($path, $size = 'w500')
    {
        if (!$path) return null;
        return "https://image.tmdb.org/t/p/{$size}{$path}";
    }

    public static function getBackdropUrl($path, $size = 'w1280')
    {
        if (!$path) return null;
        return "https://image.tmdb.org/t/p/{$size}{$path}";
    }
}
