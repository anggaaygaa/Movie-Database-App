<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $favorites = auth()->user()->favorites()->latest()->get();
        
        return view('favorites.index', [
            'favorites' => $favorites,
        ]);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'tmdb_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'poster_path' => 'nullable|string',
            'vote_average' => 'nullable|numeric',
            'release_year' => 'nullable|string|max:4',
        ]);

        $user = auth()->user();
        $tmdbId = $request->tmdb_id;

        $existing = $user->favorites()->where('tmdb_id', $tmdbId)->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'status' => 'removed',
                'message' => 'Removed from favorites',
                'count' => $user->favorites()->count(),
            ]);
        }

        $user->favorites()->create([
            'tmdb_id' => $tmdbId,
            'title' => $request->title,
            'poster_path' => $request->poster_path,
            'vote_average' => $request->vote_average ?? 0,
            'release_year' => $request->release_year,
        ]);

        return response()->json([
            'status' => 'added',
            'message' => 'Added to favorites',
            'count' => $user->favorites()->count(),
        ]);
    }

    public function check($tmdbId)
    {
        $isFavorite = auth()->user()->hasFavorite($tmdbId);
        
        return response()->json([
            'isFavorite' => $isFavorite,
        ]);
    }

    public function count()
    {
        return response()->json([
            'count' => auth()->user()->favorites()->count(),
        ]);
    }

    public function getAll()
    {
        $favorites = auth()->user()->favorites()->get()->map(function ($fav) {
            return [
                'id' => $fav->tmdb_id,
                'title' => $fav->title,
                'poster' => $fav->poster_url,
                'rating' => $fav->vote_average,
                'year' => $fav->release_year,
            ];
        });

        return response()->json($favorites);
    }
}
