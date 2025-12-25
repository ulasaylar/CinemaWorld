@extends('layout.main')

@section('content')
    <section class="film-hero">
        <div class="film-hero-bg" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.7)), url('{{ asset($movie->poster_url) }}') center/cover;"></div>
        
        <div class="container">
            <div class="film-hero-content" data-id="{{ $movie->movie_id }}" id="id-card">
                <div class="film-breadcrumb">
                    <a href="{{ route('index') }}"><i class="fas fa-home"></i> Ana Sayfa</a>
                    <span>/</span>
                    <a href="{{ route('movies') }}">Filmler</a>
                    <span>/</span>
                    <span class="current">Film Detayı</span>
                </div>
                
                <div class="film-header-info">
                    <div class="film-poster-large">
                        <img src="{{ asset($movie->poster_url) }}" alt="Film Posteri" id="filmPoster">
                        <div class="film-badge-large">
                            <span class="imdb-badge">IMDB</span>
                            <span class="rating" id="filmRating">{{ $movie->imdb_score }}</span>
                        </div>
                    </div>
                    
                    <div class="film-title-section">
                        <div class="film-year-badge" id="filmYear">{{ $movie->release_date }}</div>
                        <h1 class="film-title" id="filmTitle">{{ $movie->title }}</h1>
                        
                        <div class="film-meta-info">
                            <div class="meta-item">
                                <i class="fas fa-star"></i>
                                <span id="filmScore">{{ $movie->imdb_score }}/10</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span id="filmDuration">{{ $movie->duration_minutes }} dakika</span>
                            </div>
                        </div>
                        
                        <div class="film-genres" id="filmGenres">
                            @foreach ($movie->genres as $genre)
                                <span class="genre-badge">{{ $genre->genre }}</span>
                            @endforeach
                        </div>
                        
                        <div class="film-actions">
                            <a href="https://www.paribucineverse.com/" target="_blank" class="btn btn-primary btn-large" id="buyTicketBtn">
                                <i class="fas fa-ticket-alt"></i> Bilet Al
                            </a>
                            <button class="btn btn-outline btn-large" title="Favorilere Ekle">
                                <i class="fas fa-heart"></i> Favorilere Ekle
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="film-details-section">
        <div class="container">
            <div class="film-details-wrapper">
                <!-- Sol Taraf - Ana İçerik -->
                <main class="film-main-content">
                    <!-- Özet -->
                    <div class="film-section">
                        <h2 class="section-title">
                            <i class="fas fa-align-left"></i> Özet
                        </h2>
                        <p class="film-synopsis" id="filmSynopsis">{{ $movie->description }}</p>
                    </div>

                    <!-- Oyuncular -->
                    <div class="film-section">
                        <h2 class="section-title">
                            <i class="fas fa-users"></i> Oyuncular
                        </h2>
                        <div class="cast-grid" id="castGrid">
                            @foreach ($movie->actors->where('role', 'actor') as $actor)
                            <div class="cast-card">
                                <div class="cast-image">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($actor->name . ' ' . $actor->surname) }}&amp;size=200&amp;background=e50914&amp;color=fff" alt="Oyuncu">
                                </div>
                                <h4 class="cast-name">{{ $actor->name }} {{ $actor->surname }}</h4>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Yorumlar -->
                    <div class="film-section">
                        <h2 class="section-title">
                            <i class="fas fa-comments"></i> Kullanıcı Yorumları
                        </h2>
                        
                        <div class="comments-section">
                            @foreach($movie->reviews as $review)
                                <div class="comment-card">
                                    <div class="comment-header">
                                        <div class="comment-user">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name . ' ' . $review->user->surname) }}&amp;size=40&amp;background=e50914&amp;color=fff" alt="Kullanıcı" class="comment-avatar">
                                            <div>
                                                <h4 class="comment-name">{{ $review->user->name }} {{ $review->user->surname }}</h4>
                                                <span class="comment-date">{{ $review->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                        <div class="comment-rating">
                                            <i class="fas fa-star"></i>
                                            <span>{{ $review->rating }}/5</span>
                                        </div>
                                    </div>
                                    <p class="comment-text">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </main>

                <!-- Sağ Taraf - Sidebar -->
                <aside class="film-sidebar">
                    {{--
                    <!-- Seans Bilgileri -->
                    <div class="sidebar-card">
                        <h3 class="sidebar-title">
                            <i class="fas fa-calendar-alt"></i> Seans Saatleri
                        </h3>
                        
                        <div class="showtimes-section">
                            <div class="showtime-date" id="showtimesContainer">
                                <div class="date-selector">
                                    <button class="date-btn active" data-date="2024-12-15">
                                        <span class="date-day">Pzr</span>
                                        <span class="date-num">15</span>
                                    </button>
                                    <button class="date-btn" data-date="2024-12-16">
                                        <span class="date-day">Pzt</span>
                                        <span class="date-num">16</span>
                                    </button>
                                    <button class="date-btn" data-date="2024-12-17">
                                        <span class="date-day">Sal</span>
                                        <span class="date-num">17</span>
                                    </button>
                                    <button class="date-btn" data-date="2024-12-18">
                                        <span class="date-day">Çar</span>
                                        <span class="date-num">18</span>
                                    </button>
                                </div>

                                <div class="showtimes-list">
                                    <div class="showtime-item">
                                        <span class="time">10:00</span>
                                        <span class="cinema">Salon 1</span>
                                        <span class="format">2D</span>
                                    </div>
                                    <div class="showtime-item">
                                        <span class="time">13:30</span>
                                        <span class="cinema">Salon 2</span>
                                        <span class="format">3D</span>
                                    </div>
                                    <div class="showtime-item">
                                        <span class="time">16:45</span>
                                        <span class="cinema">Salon 3</span>
                                        <span class="format">IMAX</span>
                                    </div>
                                    <div class="showtime-item">
                                        <span class="time">19:00</span>
                                        <span class="cinema">Salon 1</span>
                                        <span class="format">2D</span>
                                    </div>
                                    <div class="showtime-item">
                                        <span class="time">21:30</span>
                                        <span class="cinema">Salon 2</span>
                                        <span class="format">3D</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    --}}

                    <!-- Film Bilgileri -->
                    <div class="sidebar-card">
                        <h3 class="sidebar-title">
                            <i class="fas fa-info-circle"></i> Film Bilgileri
                        </h3>
                        
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Yapım Yılı</span>
                                <span class="info-value" id="sidebarYear">{{ $movie->release_date }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tür</span>
                                <span class="info-value" id="sidebarGenre">
                                    @php
                                        $genres = $movie->genres->pluck('genre')->toArray();
                                    @endphp
                                    {{ implode(', ', $genres) }}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Yönetmen</span>
                                <span class="info-value" id="sidebarGenre">
                                    @foreach ($movie->actors->where('role', 'director') as $actor)                                    
                                        {{ $actor->name }} {{ $actor->surname }}
                                    @endforeach
                                </span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

@section('js')
{{-- Favorileme --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const favoriteBtn = document.querySelector('.btn-outline[title="Favorilere Ekle"]');

        if (favoriteBtn) {
            favoriteBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const container = document.getElementById('id-card');
                const movieId = container.getAttribute('data-id');

                favoriteBtn.disabled = true;

                axios.post('{{ route('favorite.movie') }}', {
                    movie_id: movieId,
                })
                .then(response => {
                    if (response.data.success) {
                        Toastify({
                            text: response.data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                    } else if (response.data.already_favorited) {
                        Toastify({
                            text: response.data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        }).showToast();
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (error.response && error.response.status === 401) {
                         Toastify({
                            text: "Favorilere eklemek için giriş yapmalısınız.",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#e74c3c",
                        }).showToast();
                    } else {
                        Toastify({
                            text: "Bir hata oluştu. Lütfen tekrar deneyin.",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        }).showToast();
                    }
                })
                .finally(() => {
                    favoriteBtn.disabled = false;
                });
            });
        }
    });
</script>
@endsection