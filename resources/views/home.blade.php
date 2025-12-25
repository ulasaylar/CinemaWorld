@extends('layout.main')

@section('content')
    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide active">
                <div class="hero-bg" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1920') center/cover;"></div>
                <div class="container spec-resp">
                    <div class="hero-content" style="padding:2rem;">
                        <h1 class="hero-title">Sinemanın Büyüsüne<br>Hoş Geldiniz</h1>
                        <p class="hero-description">En yeni filmleri keşfedin, puanlayın ve yorumlayın</p>
                        <div class="hero-actions">
                            <a href="{{ route('movies') }}" class="btn btn-large btn-primary">
                                <i class="fas fa-play-circle"></i> Filmleri Keşfet
                            </a>
                            <a href="{{ route('forum') }}" class="btn btn-large btn-outline">
                                <i class="fas fa-share"></i> Forumu Gez
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="movies-section" id="vizyondaki-filmler">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Vizyona girecekler!</h2>
                <a href="{{ route('halls') }}" class="btn btn-outline">Vizyondakileri gör <i class="fas fa-arrow-right"></i></a>
            </div>
            
            <div class="movies-grid">
                @foreach ($movies as $movie)
                    <div class="movie-card" data-id="{{ $movie->movie_id }}">
                        <div class="movie-poster">
                            <img src="{{ asset($movie->poster_url) }}" alt="The Social Network">
                            <div class="movie-overlay">
                            </div>
                            <span class="movie-badge">{{ $movie->release_date }}</span>
                        </div>
                        <div class="movie-info">
                            <h3 class="movie-title">{{ $movie->title }}</h3>
                            <div class="movie-genres">
                                @foreach ($movie->genres as $genre)
                                    <span class="genre-tag">{{ $genre->genre }}</span>
                                @endforeach
                            </div>
                            <p class="movie-desc">{{ $movie->description }}</p>
                            <div class="movie-actions">
                                <a href="https://www.paribucineverse.com/" target="_blank" class="btn btn-primary btn-block">Bilet Al</a>
                                <button class="btn-icon" title="Favorilere Ekle"><i class="fas fa-heart"></i></button>
                                <a href="{{ route('movie.details', $movie->movie_id) }}" class="btn-icon" title="Detaya git"><i class="fas fa-info-circle"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="section-header center">
                <h2 class="section-title">Neden CinemaWorld?</h2>
                <p class="section-subtitle">Modern sinema deneyimi için ihtiyacınız olan her şey</p>
            </div>
            
            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Film Puanlama</h3>
                    <p>İzlediğiniz filmlere puan verin</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bookmark"></i>
                    </div>
                    <h3>İzleme Listesi</h3>
                    <p>Gitmeyi planladığınız filmleri listeleyin</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Bildirimler</h3>
                    <p>Yeni filmler ve kampanyalar hakkında anında haberdar olun</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobil Uyumlu</h3>
                    <p>Her cihazdan kolayca erişim sağlayın</p>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('js')
{{-- Favorileme --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const favoriteButtons = document.querySelectorAll('.btn-icon[title="Favorilere Ekle"]');

        favoriteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const clickedBtn = this;
                const movieCard = clickedBtn.closest('.movie-card');
                
                if (!movieCard) return;

                const movieId = movieCard.getAttribute('data-id');

                clickedBtn.disabled = true;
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
                    clickedBtn.disabled = false;
                });
            });
        });
    });
</script>
@endsection