@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
    <!-- Section Header -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-heart"></i>
            <span>My Wishlist</span>
        </h2>
    </div>

    <!-- Movies Grid -->
    <div class="movies-grid" id="moviesGrid">
        @forelse($favorites as $favorite)
            @php
                $posterUrl = $favorite->poster_url ?? 'https://via.placeholder.com/500x750?text=No+Poster';
            @endphp
            <div class="movie-card" onclick="openMovieModal({{ $favorite->tmdb_id }})">
                <img class="movie-poster" src="{{ $posterUrl }}" alt="{{ $favorite->title }}" loading="lazy">
                <button class="wishlist-btn active" 
                        onclick="event.stopPropagation(); removeFavorite({{ $favorite->id }}, this.closest('.movie-card'))">
                    <i class="fas fa-heart"></i>
                </button>
                <div class="movie-overlay">
                    <h3 class="movie-title">{{ $favorite->title }}</h3>
                    <div class="movie-meta">
                        <span class="movie-year">{{ $favorite->release_year ?? 'N/A' }}</span>
                        <span class="movie-rating">
                            <i class="fas fa-star"></i>
                            {{ $favorite->vote_average ? number_format($favorite->vote_average, 1) : 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-heart-broken"></i>
                <h3>Your wishlist is empty</h3>
                <p>Start adding movies you love!</p>
                <a href="{{ route('movies.index') }}" class="modal-btn primary" style="display: inline-flex; margin-top: 1rem;">
                    <i class="fas fa-film"></i>
                    Browse Movies
                </a>
            </div>
        @endforelse
    </div>

    <!-- Movie Modal (same as index) -->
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
                        <i class="fas fa-heart"></i>
                        <span>Remove from Wishlist</span>
                    </button>
                    <button class="modal-btn secondary" onclick="closeModal()">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let currentMovie = null;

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

            const posterUrl = getPosterUrl(data.movie.poster_path);
            const backdropUrl = getBackdropUrl(data.movie.backdrop_path) || posterUrl;
            const year = data.movie.release_date ? data.movie.release_date.split('-')[0] : 'N/A';

            document.getElementById('modalBackdrop').src = backdropUrl;
            document.getElementById('modalPoster').src = posterUrl;
            document.getElementById('modalTitle').textContent = data.movie.title;
            document.getElementById('modalRating').textContent = data.movie.vote_average?.toFixed(1) || 'N/A';
            document.getElementById('modalYear').textContent = year;
            document.getElementById('modalOverview').textContent = data.movie.overview || 'No overview available.';

            const genresContainer = document.getElementById('modalGenres');
            genresContainer.innerHTML = (data.movie.genres || []).map(g => 
                `<span class="genre-tag">${g.name}</span>`
            ).join('');

            const wishlistBtn = document.getElementById('modalWishlistBtn');
            wishlistBtn.innerHTML = '<i class="fas fa-heart"></i><span>Remove from Wishlist</span>';
            wishlistBtn.onclick = () => toggleFavoriteFromModal();

        } catch (error) {
            showToast('Error loading movie details', 'error');
        }
    }

    function closeModal() {
        document.getElementById('movieModal').classList.remove('active');
        document.body.style.overflow = '';
        currentMovie = null;
    }

    document.getElementById('movieModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    async function toggleFavoriteFromModal() {
        if (!currentMovie) return;

        const year = currentMovie.release_date ? currentMovie.release_date.split('-')[0] : '';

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
            showToast(data.message);

            const countEl = document.getElementById('wishlistCount');
            if (countEl) countEl.textContent = data.count;

            if (data.status === 'removed') {
                closeModal();
                location.reload();
            }
        } catch (error) {
            showToast('Error updating wishlist', 'error');
        }
    }

    async function removeFavorite(favoriteId, cardElement) {
        // Get the tmdb_id from the card's onclick attribute
        const onclickAttr = cardElement.getAttribute('onclick');
        const tmdbIdMatch = onclickAttr.match(/openMovieModal\((\d+)\)/);
        const tmdbId = tmdbIdMatch ? tmdbIdMatch[1] : null;

        if (!tmdbId) return;

        try {
            const response = await fetch('{{ route("api.favorites.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    tmdb_id: parseInt(tmdbId),
                    title: '',
                    poster_path: '',
                    vote_average: 0,
                    release_year: '',
                }),
            });

            const data = await response.json();
            showToast(data.message);

            const countEl = document.getElementById('wishlistCount');
            if (countEl) countEl.textContent = data.count;

            // Remove card with animation
            cardElement.style.transform = 'scale(0)';
            cardElement.style.opacity = '0';
            setTimeout(() => {
                cardElement.remove();
                // Check if grid is now empty
                const grid = document.getElementById('moviesGrid');
                if (grid.querySelectorAll('.movie-card').length === 0) {
                    grid.innerHTML = `
                        <div class="empty-state" style="grid-column: 1/-1;">
                            <i class="fas fa-heart-broken"></i>
                            <h3>Your wishlist is empty</h3>
                            <p>Start adding movies you love!</p>
                            <a href="{{ route('movies.index') }}" class="modal-btn primary" style="display: inline-flex; margin-top: 1rem;">
                                <i class="fas fa-film"></i>
                                Browse Movies
                            </a>
                        </div>
                    `;
                }
            }, 300);
        } catch (error) {
            showToast('Error removing from wishlist', 'error');
        }
    }
</script>
@endsection
