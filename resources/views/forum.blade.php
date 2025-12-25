 @extends('layout.main')

@section('content')
    <section class="reviews-hero">
        <div class="container">
            <div class="reviews-header">
                <h1 class="page-title">Film Değerlendirmeleri</h1>
                <p class="page-subtitle">Kullanıcıların filmler hakkında verdiği puanları ve yorumları görüntüleyin</p>
            </div>
        </div>
    </section>

    <section class="reviews-section">
        <div class="container">
            <div class="reviews-wrapper">

                <aside class="reviews-sidebar">
                    <div class="reviews-card">
                        <h3 class="sidebar-title">En Yüksek Puanlı Filmler</h3>
                        <ul class="top-movies-list">
                            @foreach ($topRatedMovies as $movie)
                                <li class="top-movie-item">
                                    <div class="top-movie-poster">
                                        <img src="{{ asset($movie->poster_url) }}" alt="{{ $movie->title }}">
                                    </div>
                                    <div class="top-movie-info">
                                        <p class="top-movie-name">{{ $movie->title }}</p>
                                        <p class="top-movie-name" style="color: var(--text-secondary);">{{ $movie->release_date }}</p>
                                        <div class="top-movie-rating">
                                            @php
                                                $rating = floatval($movie->average_rating ?? 0);
                                                $fullStars = floor($rating);
                                                $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                            @endphp
                                            
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $fullStars)
                                                    <i class="fas fa-star filled"></i>
                                                @elseif ($i == $fullStars + 1 && $hasHalfStar)
                                                    <i class="fas fa-star-half-alt filled"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                            <span>{{ number_format($rating, 1) }}</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>

                <main class="reviews-main">       
                    <div class="reviews-list">
                        @foreach($reviews as $review)
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="review-movie-poster">
                                        <img src="{{ asset($review->movie->poster_url) }}" alt="{{ $review->movie->title }}">
                                    </div>
                                    <div class="review-content">
                                        <h3 class="review-movie-title">{{ $review->movie->title }}</h3>
                                        <p class="review-movie-year">{{ $review->movie->release_date }}</p>
                                        <p class="review-movie-year" style="color: white;">{{ $review->comment }}</p>
                                        <div class="review-rating-section">
                                            <div class="star-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'filled' : 'empty' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="rating-score">{{ $review->rating }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="review-body">
                                    <div class="review-user">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name . ' ' . $review->user->surname) }}&background=e50914&color=fff" alt="{{ $review->user->name }}" class="user-avatar">
                                        <div class="user-info">
                                            <p class="user-name">{{ $review->user->name }} {{ $review->user->surname }}</p>
                                            <p class="user-date">{{ $review->created_at }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </main>
            </div>
        </div>
    </section>
@endsection

@section('js')

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const filterLinks = document.querySelectorAll('.filter-link');
            filterLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    filterLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });


            const paginationNumbers = document.querySelectorAll('.pagination-number');
            paginationNumbers.forEach(btn => {
                btn.addEventListener('click', function() {
                    paginationNumbers.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                });
            });


            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('active');
                });
            });
        });
    </script>
@endsection