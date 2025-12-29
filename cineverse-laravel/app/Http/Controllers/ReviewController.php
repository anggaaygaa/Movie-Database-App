<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('getByMovie');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tmdb_id' => 'required|integer',
            'movie_title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        
        // Check if user already has a review for this movie
        $existing = $user->reviews()->where('tmdb_id', $request->tmdb_id)->first();

        if ($existing) {
            // Update existing review
            $existing->update([
                'rating' => $request->rating,
                'content' => $request->content,
            ]);

            return response()->json([
                'status' => 'updated',
                'message' => 'Review updated successfully',
                'review' => $existing->load('user:id,name'),
            ]);
        }

        // Create new review
        $review = $user->reviews()->create([
            'tmdb_id' => $request->tmdb_id,
            'movie_title' => $request->movie_title,
            'rating' => $request->rating,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => 'created',
            'message' => 'Review submitted successfully',
            'review' => $review->load('user:id,name'),
        ]);
    }

    public function destroy($id)
    {
        $review = auth()->user()->reviews()->findOrFail($id);
        $review->delete();

        return response()->json([
            'status' => 'deleted',
            'message' => 'Review deleted successfully',
        ]);
    }

    public function getByMovie($tmdbId)
    {
        $reviews = Review::where('tmdb_id', $tmdbId)
            ->with('user:id,name')
            ->latest()
            ->get();

        return response()->json([
            'reviews' => $reviews,
            'averageRating' => Review::getAverageRating($tmdbId),
            'count' => $reviews->count(),
        ]);
    }

    public function userReviews()
    {
        $reviews = auth()->user()->reviews()->latest()->get();

        return view('reviews.index', [
            'reviews' => $reviews,
        ]);
    }
}
