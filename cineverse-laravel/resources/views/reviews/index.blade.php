@extends('layouts.app')

@section('title', 'My Reviews')

@section('content')
    <!-- Section Header -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-star"></i>
            <span>My Reviews</span>
        </h2>
    </div>

    <div style="max-width: 800px;">
        @forelse($reviews as $review)
            <div class="review-card" style="margin-bottom: 1.5rem;">
                <div class="review-header">
                    <div class="review-user" style="cursor: pointer;" onclick="window.location.href='/movie/{{ $review->tmdb_id }}'">
                        <h4 style="font-size: 1.1rem;">{{ $review->movie_title }}</h4>
                    </div>
                    <div class="review-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                        @endfor
                    </div>
                </div>
                @if($review->content)
                    <p class="review-content">{{ $review->content }}</p>
                @endif
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                    <span style="color: var(--text-secondary); font-size: 0.85rem;">
                        {{ $review->created_at->diffForHumans() }}
                    </span>
                    <button class="modal-btn secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;" onclick="deleteReview({{ $review->id }}, this.closest('.review-card'))">
                        <i class="fas fa-trash"></i>
                        Delete
                    </button>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-star"></i>
                <h3>No reviews yet</h3>
                <p>Start reviewing movies you've watched!</p>
                <a href="{{ route('movies.index') }}" class="modal-btn primary" style="display: inline-flex; margin-top: 1rem;">
                    <i class="fas fa-film"></i>
                    Browse Movies
                </a>
            </div>
        @endforelse
    </div>
@endsection

@section('scripts')
<script>
    async function deleteReview(reviewId, cardElement) {
        if (!confirm('Are you sure you want to delete this review?')) {
            return;
        }

        try {
            const response = await fetch(`/api/reviews/${reviewId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            showToast(data.message);

            // Remove card with animation
            cardElement.style.transform = 'scale(0)';
            cardElement.style.opacity = '0';
            setTimeout(() => {
                cardElement.remove();
                // Check if list is now empty
                if (document.querySelectorAll('.review-card').length === 0) {
                    document.querySelector('div[style*="max-width"]').innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-star"></i>
                            <h3>No reviews yet</h3>
                            <p>Start reviewing movies you've watched!</p>
                            <a href="{{ route('movies.index') }}" class="modal-btn primary" style="display: inline-flex; margin-top: 1rem;">
                                <i class="fas fa-film"></i>
                                Browse Movies
                            </a>
                        </div>
                    `;
                }
            }, 300);
        } catch (error) {
            showToast('Error deleting review', 'error');
        }
    }
</script>
@endsection
