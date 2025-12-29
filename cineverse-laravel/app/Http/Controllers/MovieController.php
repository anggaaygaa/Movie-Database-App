<?php

namespace App\Http\Controllers;

use App\Services\TmdbService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $tmdb;

    public function __construct(TmdbService $tmdb)
    {
        $this->tmdb = $tmdb;
    }

    public function index()
    {
        $trending = $this->tmdb->getTrending();
        $genres = $this->tmdb->getGenres();
        
        return view('movies.index', [
            'movies' => $trending['results'] ?? [],
            'genres' => $genres['genres'] ?? [],
            'currentGenre' => null,
            'pageTitle' => 'Trending Movies',
            'pageIcon' => 'fa-fire',
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $genres = $this->tmdb->getGenres();
        
        if (empty($query)) {
            return redirect()->route('movies.index');
        }

        $results = $this->tmdb->searchMovies($query);
        
        return view('movies.index', [
            'movies' => $results['results'] ?? [],
            'genres' => $genres['genres'] ?? [],
            'currentGenre' => null,
            'pageTitle' => "Results for \"{$query}\"",
            'pageIcon' => 'fa-search',
            'searchQuery' => $query,
        ]);
    }

    public function byGenre($genreId)
    {
        $results = $this->tmdb->getMoviesByGenre($genreId);
        $genres = $this->tmdb->getGenres();
        
        $genreName = collect($genres['genres'] ?? [])->firstWhere('id', (int)$genreId)['name'] ?? 'Unknown';
        
        return view('movies.index', [
            'movies' => $results['results'] ?? [],
            'genres' => $genres['genres'] ?? [],
            'currentGenre' => (int)$genreId,
            'pageTitle' => "{$genreName} Movies",
            'pageIcon' => 'fa-film',
        ]);
    }

    public function show($id)
    {
        $movie = $this->tmdb->getMovie($id);
        
        if (!$movie) {
            abort(404);
        }

        $reviews = \App\Models\Review::where('tmdb_id', $id)
            ->with('user')
            ->latest()
            ->get();

        $userReview = null;
        $isFavorite = false;

        if (auth()->check()) {
            $userReview = auth()->user()->reviews()->where('tmdb_id', $id)->first();
            $isFavorite = auth()->user()->hasFavorite($id);
        }

        return view('movies.show', [
            'movie' => $movie,
            'reviews' => $reviews,
            'userReview' => $userReview,
            'isFavorite' => $isFavorite,
            'averageRating' => \App\Models\Review::getAverageRating($id),
            'reviewCount' => \App\Models\Review::getReviewCount($id),
        ]);
    }

    public function getMovieJson($id)
    {
        $movie = $this->tmdb->getMovie($id);
        
        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        $reviews = \App\Models\Review::where('tmdb_id', $id)
            ->with('user:id,name')
            ->latest()
            ->take(5)
            ->get();

        $isFavorite = false;
        $userReview = null;

        if (auth()->check()) {
            $isFavorite = auth()->user()->hasFavorite($id);
            $userReview = auth()->user()->reviews()->where('tmdb_id', $id)->first();
        }

        return response()->json([
            'movie' => $movie,
            'reviews' => $reviews,
            'isFavorite' => $isFavorite,
            'userReview' => $userReview,
            'averageRating' => \App\Models\Review::getAverageRating($id),
            'reviewCount' => \App\Models\Review::getReviewCount($id),
        ]);
    }
}
