@extends('layout.main')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Filmler</h1>
            <p class="page-subtitle">En yeni ve popüler filmleri keşfedin</p>
        </div>
    </section>
    
    <section class="movies-list-section">
        <div class="container">
            <div class="movies-grid">
                @foreach ($movies as $movie)
                    <div class="movie-card" data-id="{{ $movie->movie_id }}">
                        <div class="movie-poster">
                        <img src="{{ asset($movie->poster_url) }}" alt="Film">
                            <div class="movie-overlay">
                            </div>
                            <span class="movie-badge">{{ $movie->release_date }}</span>
                        </div>
                        <div class="movie-info">
                            <div style="height: 100%; display: flex; flex-direction: column; justify-content: flex-start;">
                                <div>
                                    <h3 class="movie-title">{{ $movie->title }}</h3>
                                    <div class="movie-meta">
                                        <span><i class="fas fa-clock"></i> {{ $movie->duration_minutes }} dk</span>
                                        <span><i class="fas fa-star"></i> {{ $movie->imdb_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="movie-genres">
                                        @foreach ($movie->genres as $genre)
                                            <span class="genre-tag">{{ $genre->genre }}</span>
                                        @endforeach
                                    </div>
                                    
                                </div>
                            </div>
                            <div style="display: flex;flex-direction:column; gap: .5rem;">
                                <div>
                                    <a href="{{ route('movie.details', $movie->movie_id) }}" class="btn-spec" title="Detaya git">Detaya Git</a>
                                </div>
                                <div class="movie-actions">
                                    <a href="https://www.paribucineverse.com/" target="_blank" class="btn btn-primary btn-block">Bilet Al</a>
                                    <a class="btn-icon" href="javascript:void(0)" title="İzlediklerime Ekle"><i class="fas fa-check"></i></a>
                                    <button class="btn-icon" title="Favorilere Ekle"><i class="fas fa-heart"></i></button>
                                    <button class="btn-icon" title="Değerlendir" onclick="toggleReviewForm(this)"><i class="fas fa-star"></i></button>
                                </div>
                            </div>
                            

                            <div class="review-form" style="display: none;">
                                <form class="reviewForm">
                                    @csrf
                                    <input type="hidden" name="movie_id" value="{{ $movie->movie_id }}">

                                    <label for="rating">Puanla (1-5):</label>
                                    <select name="rating" class="rating-select" required>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                    
                                    <label for="comment">Yorum Yaz:</label>
                                    <textarea name="comment" class="comment-textarea" placeholder="Yorumunuzu yazın..."></textarea>
                                    
                                    <button type="submit" class="btn btn-submit-review">Yorum Gönder</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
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
            button.addEventListener('click', function() {
                const movieCard = this.closest('.movie-card');
                const movieId = movieCard.getAttribute('data-id');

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
                            stopOnFocus: true,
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
                });
            });
        });
    });
</script>
{{-- İzlediklerime ekleme--}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addWatchedButtons = document.querySelectorAll('.btn-icon[title="İzlediklerime Ekle"]');

        addWatchedButtons.forEach(button => {
            button.addEventListener('click', function() {
                const movieCard = this.closest('.movie-card');
                const movieId = movieCard.getAttribute('data-id');

                axios.post('{{ route('watched.movie') }}', {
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
                    } else if (response.data.already_listed) {
                        Toastify({
                            text: response.data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                            stopOnFocus: true,
                        }).showToast();
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (error.response && error.response.status === 401) {
                         Toastify({
                            text: "Liste işlemleri için giriş yapmalısınız.",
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
                });
            });
        });
    });
</script>
{{-- Değerlendirme --}}
<script>
    function toggleReviewForm(button) {
        const movieCard = button.closest('.movie-card');
        const reviewForm = movieCard.querySelector('.review-form');
        const movieInfo = movieCard.querySelector('.movie-info');
        const detayBtn = movieCard.querySelector('.btn-spec');
        const movieActions = movieCard.querySelector('.movie-actions');
        
        if (reviewForm) {
            if (reviewForm.style.display === 'none' || reviewForm.style.display === '') {
                reviewForm.style.display = 'block';
                movieInfo.style.height = '53vh';
                detayBtn.style.display = 'none';
                movieActions.style.marginBottom = '.5rem';
            } else {
                reviewForm.style.display = 'none';
                movieInfo.style.height = '35vh';
                detayBtn.style.display = 'inline-block';
                movieActions.style.marginBottom = '0';
            }
        } else {
            console.error('Review form bulunamadı!');
        }
    }

    document.querySelectorAll('.reviewForm').forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const rating = this.querySelector('.rating-select').value;
            const comment = this.querySelector('.comment-textarea').value.trim();
            const movieId = this.querySelector('input[name="movie_id"]').value;
            if (rating < 1 || rating > 5) {
                Toastify({
                    text: 'Lütfen 1 ile 5 arasında bir puan seçin.',
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                    stopOnFocus: true,
                }).showToast();
                return;
            }

            axios.post('{{ route('add.review') }}', {
                movie_id: movieId,
                rating: rating,
                comment: comment,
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
                }
                else if (response.data.already_reviewed) {
                    Toastify({
                        text: response.data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        stopOnFocus: true,
                    }).showToast();
                }
            })
            .catch(error => {
                console.error(error);
                if (error.response && error.response.status === 401) {
                    Toastify({
                        text: "Değerlendirmek için giriş yapmalısınız.",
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
            });
        });
    });
</script>
@endsection