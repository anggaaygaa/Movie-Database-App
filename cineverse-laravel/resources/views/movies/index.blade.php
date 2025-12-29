@extends('layouts.app')

@section('title', $pageTitle ?? 'Movies')

@section('content')
    <!-- Genre Filter -->
    <div class="genre-filter">
        <a href="{{ route('movies.index') }}" class="genre-btn {{ $currentGenre === null ? 'active' : '' }}">All</a>
        @foreach($genres as $genre)
            <a href="{{ route('movies.genre', $genre['id']) }}" 
               class="genre-btn {{ $currentGenre === $genre['id'] ? 'active' : '' }}">
                {{ $genre['name'] }}
            </a>
        @endforeach
    </div>

    <!-- Section Header -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas {{ $pageIcon ?? 'fa-film' }}"></i>
            <span>{{ $pageTitle ?? 'Movies' }}</span>
        </h2>
    </div>

    <!-- Movies Grid -->
    <div class="movies-grid" id="moviesGrid">
        @forelse($movies as $movie)
            @php
                $posterUrl = $movie['poster_path'] 
                    ? 'https://image.tmdb.org/t/p/w500' . $movie['poster_path'] 
                    : 'https://via.placeholder.com/500x750?text=No+Poster';
                $year = isset($movie['release_date']) ? substr($movie['release_date'], 0, 4) : 'N/A';
                $rating = isset($movie['vote_average']) ? number_format($movie['vote_average'], 1) : 'N/A';
                $isFavorite = auth()->check() && auth()->user()->hasFavorite($movie['id']);
            @endphp
            <div class="movie-card" onclick="openMovieModal({{ $movie['id'] }})">
                <img class="movie-poster" src="{{ $posterUrl }}" alt="{{ $movie['title'] }}" loading="lazy">
                <button class="wishlist-btn {{ $isFavorite ? 'active' : '' }}" 
                        onclick="event.stopPropagation(); toggleFavorite({{ $movie['id'] }}, '{{ addslashes($movie['title']) }}', '{{ $movie['poster_path'] ?? '' }}', {{ $movie['vote_average'] ?? 0 }}, '{{ $year }}', this)">
                    <i class="{{ $isFavorite ? 'fas' : 'far' }} fa-heart"></i>
                </button>
                <div class="movie-overlay">
                    <h3 class="movie-title">{{ $movie['title'] }}</h3>
                    <div class="movie-meta">
                        <span class="movie-year">{{ $year }}</span>
                        <span class="movie-rating">
                            <i class="fas fa-star"></i>
                            {{ $rating }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-film"></i>
                <h3>No movies found</h3>
                <p>Try searching for something else or browse by genre</p>
            </div>
        @endforelse
    </div>

    <!-- Movie Modal -->
    <div class="modal-overlay" id="movieModal">
        <div class="modal">
            <div class="modal-header">
                <img class="modal-backdrop" id="modalBackdrop" src="" alt="">
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-poster-container">
                    <img class="modal-poster" id="modalPoster" src="" alt="">
                </div>
            </div>
            <div class="modal-body">
                <h2 class="modal-title" id="modalTitle"></h2>
                <div class="modal-meta">
                    <div class="modal-rating">
                        <i class="fas fa-star"></i>
                        <span id="modalRating"></span>
                    </div>
                    <span class="modal-year" id="modalYear"></span>
                </div>
                <div class="modal-genres" id="modalGenres"></div>
                <p class="modal-overview" id="modalOverview"></p>
                <div class="modal-actions">
                    <button class="modal-btn primary" id="modalWishlistBtn">
                        <i class="far fa-heart"></i>
                        <span>Add to Wishlist</span>
                    </button>
                    <button class="modal-btn secondary" onclick="closeModal()">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back</span>
                    </button>
                </div>

                <!-- Reviews Section -->
                <div class="reviews-section">
                    <div class="reviews-header">
                        <h3 class="reviews-title">
                            <i class="fas fa-comments"></i>
                            Reviews (<span id="reviewCount">0</span>)
                        </h3>
                        <div id="userAverageRating"></div>
                    </div>

                    @auth
                    <div class="review-form" id="reviewForm">
                        <h4 style="margin-bottom: 1rem;">Write a Review</h4>
                        <div class="star-rating" id="starRating">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <textarea class="review-textarea" id="reviewContent" placeholder="Share your thoughts about this movie..."></textarea>
                        <button class="modal-btn primary" onclick="submitReview()">
                            <i class="fas fa-paper-plane"></i>
                            Submit Review
                        </button>
                    </div>
                    @else
                    <div class="review-form">
                        <p style="text-align: center; color: var(--text-secondary);">
                            <a href="{{ route('login') }}" style="color: var(--accent-primary);">Login</a> to write a review
                        </p>
                    </div>
                    @endauth

                    <div id="reviewsList"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let currentMovie = null;
    let selectedRating = 0;

    // Star rating interaction
    document.querySelectorAll('#starRating i').forEach(star => {
        star.addEventListener('click', function() {
            selectedRating = parseInt(this.dataset.rating);
            updateStars();
        });

        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            highlightStars(rating);
        });
    });

    document.getElementById('starRating')?.addEventListener('mouseleave', function() {
        updateStars();
    });

    function highlightStars(rating) {
        document.querySelectorAll('#starRating i').forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('far');
                star.classList.add('fas', 'active');
            } else {
                star.classList.remove('fas', 'active');
                star.classList.add('far');
            }
        });
    }

    function updateStars() {
        highlightStars(selectedRating);
    }

    // Open movie modal
    async function openMovieModal(movieId) {
        const modal = document.getElementById('movieModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';

        try {
            const response = await fetch(`/api/movie/${movieId}`);
            const data = await response.json();
            
            if (data.error) {
                showToast('Movie not found', 'error');
                closeModal();
                return;
            }

            currentMovie = data.movie;

            // Update modal content
            const posterUrl = getPosterUrl(data.movie.poster_path);
            const backdropUrl = getBackdropUrl(data.movie.backdrop_path) || posterUrl;
            const year = data.movie.release_date ? data.movie.release_date.split('-')[0] : 'N/A';

            document.getElementById('modalBackdrop').src = backdropUrl;
            document.getElementById('modalPoster').src = posterUrl;
            document.getElementById('modalTitle').textContent = data.movie.title;
            document.getElementById('modalRating').textContent = data.movie.vote_average?.toFixed(1) || 'N/A';
            document.getElementById('modalYear').textContent = year;
            document.getElementById('modalOverview').textContent = data.movie.overview || 'No overview available.';

            // Genres
            const genresContainer = document.getElementById('modalGenres');
            genresContainer.innerHTML = (data.movie.genres || []).map(g => 
                `<span class="genre-tag">${g.name}</span>`
            ).join('');

            // Wishlist button
            const wishlistBtn = document.getElementById('modalWishlistBtn');
            if (data.isFavorite) {
                wishlistBtn.innerHTML = '<i class="fas fa-heart"></i><span>Remove from Wishlist</span>';
                wishlistBtn.classList.add('active');
            } else {
                wishlistBtn.innerHTML = '<i class="far fa-heart"></i><span>Add to Wishlist</span>';
                wishlistBtn.classList.remove('active');
            }
            wishlistBtn.onclick = () => toggleFavoriteFromModal();

            // User's existing review
            if (data.userReview) {
                selectedRating = data.userReview.rating;
                updateStars();
                document.getElementById('reviewContent').value = data.userReview.content || '';
            } else {
                selectedRating = 0;
                updateStars();
                if (document.getElementById('reviewContent')) {
                    document.getElementById('reviewContent').value = '';
                }
            }

            // Reviews
            document.getElementById('reviewCount').textContent = data.reviewCount || 0;
            updateReviewsList(data.reviews || []);

            // User average rating
            if (data.averageRating) {
                document.getElementById('userAverageRating').innerHTML = 
                    `<span style="color: var(--rating-gold);"><i class="fas fa-star"></i> ${parseFloat(data.averageRating).toFixed(1)}</span> user rating`;
            } else {
                document.getElementById('userAverageRating').innerHTML = '';
            }

        } catch (error) {
            console.error('Error loading movie:', error);
            showToast('Error loading movie details', 'error');
        }
    }

    function closeModal() {
        document.getElementById('movieModal').classList.remove('active');
        document.body.style.overflow = '';
        currentMovie = null;
    }

    // Close modal on overlay click
    document.getElementById('movieModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    // Toggle favorite from modal
    async function toggleFavoriteFromModal() {
        if (!currentMovie) return;

        @guest
            window.location.href = '{{ route("login") }}';
            return;
        @endguest

        const year = currentMovie.release_date ? currentMovie.release_date.split('-')[0] : '';
        const btn = document.getElementById('modalWishlistBtn');

        try {
            const response = await fetch('{{ route("api.favorites.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    tmdb_id: currentMovie.id,
                    title: currentMovie.title,
                    poster_path: currentMovie.poster_path,
                    vote_average: currentMovie.vote_average,
                    release_year: year,
                }),
            });

            const data = await response.json();
            
            if (data.status === 'added') {
                btn.innerHTML = '<i class="fas fa-heart"></i><span>Remove from Wishlist</span>';
                showToast('Added to wishlist');
            } else {
                btn.innerHTML = '<i class="far fa-heart"></i><span>Add to Wishlist</span>';
                showToast('Removed from wishlist');
            }

            // Update count
            const countEl = document.getElementById('wishlistCount');
            if (countEl) countEl.textContent = data.count;

            // Update card button if visible
            const cardBtn = document.querySelector(`.movie-card .wishlist-btn[onclick*="${currentMovie.id}"]`);
            if (cardBtn) {
                if (data.status === 'added') {
                    cardBtn.classList.add('active');
                    cardBtn.innerHTML = '<i class="fas fa-heart"></i>';
                } else {
                    cardBtn.classList.remove('active');
                    cardBtn.innerHTML = '<i class="far fa-heart"></i>';
                }
            }
        } catch (error) {
            showToast('Error updating wishlist', 'error');
        }
    }

    // Submit review
    async function submitReview() {
        if (!currentMovie) return;
        if (selectedRating === 0) {
            showToast('Please select a rating', 'error');
            return;
        }

        const content = document.getElementById('reviewContent').value;

        try {
            const response = await fetch('{{ route("api.reviews.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    tmdb_id: currentMovie.id,
                    movie_title: currentMovie.title,
                    rating: selectedRating,
                    content: content,
                }),
            });

            const data = await response.json();
            showToast(data.message);

            // Refresh reviews
            const reviewsResponse = await fetch(`/api/reviews/${currentMovie.id}`);
            const reviewsData = await reviewsResponse.json();
            
            document.getElementById('reviewCount').textContent = reviewsData.count;
            updateReviewsList(reviewsData.reviews);

            if (reviewsData.averageRating) {
                document.getElementById('userAverageRating').innerHTML = 
                    `<span style="color: var(--rating-gold);"><i class="fas fa-star"></i> ${parseFloat(reviewsData.averageRating).toFixed(1)}</span> user rating`;
            }

        } catch (error) {
            showToast('Error submitting review', 'error');
        }
    }

    function updateReviewsList(reviews) {
        const container = document.getElementById('reviewsList');
        
        if (reviews.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 1rem;">No reviews yet. Be the first to review!</p>';
            return;
        }

        container.innerHTML = reviews.map(review => `
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user">
                        <div class="review-user-avatar">${review.user.name.charAt(0)}</div>
                        <span class="review-user-name">${review.user.name}</span>
                    </div>
                    <div class="review-rating">
                        ${[1,2,3,4,5].map(i => `<i class="${i <= review.rating ? 'fas' : 'far'} fa-star"></i>`).join('')}
                    </div>
                </div>
                ${review.content ? `<p class="review-content">${review.content}</p>` : ''}
            </div>
        `).join('');
    }
</script>
@endsection
