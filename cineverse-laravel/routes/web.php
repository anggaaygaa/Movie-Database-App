<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home & Movies
Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');
Route::get('/genre/{id}', [MovieController::class, 'byGenre'])->name('movies.genre');
Route::get('/movie/{id}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/api/movie/{id}', [MovieController::class, 'getMovieJson'])->name('api.movie');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/api/favorites/toggle', [FavoriteController::class, 'toggle'])->name('api.favorites.toggle');
    Route::get('/api/favorites/check/{tmdbId}', [FavoriteController::class, 'check'])->name('api.favorites.check');
    Route::get('/api/favorites/count', [FavoriteController::class, 'count'])->name('api.favorites.count');
    Route::get('/api/favorites', [FavoriteController::class, 'getAll'])->name('api.favorites.all');
    
    // Reviews
    Route::post('/api/reviews', [ReviewController::class, 'store'])->name('api.reviews.store');
    Route::delete('/api/reviews/{id}', [ReviewController::class, 'destroy'])->name('api.reviews.destroy');
    Route::get('/my-reviews', [ReviewController::class, 'userReviews'])->name('reviews.index');
});

Route::get('/api/reviews/{tmdbId}', [ReviewController::class, 'getByMovie'])->name('api.reviews.movie');
