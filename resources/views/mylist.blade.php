@extends('layout.main')

@section('content')
    <section class="mylist-hero">
        <div class="container">
            <div class="mylist-header">
                <h1 class="page-title">Listelerim</h1>
                <p class="page-subtitle">İzlediğiniz ve izleyeceğiniz filmleri yönetin</p>
            </div>
        </div>
    </section>

    <section class="mylist-section">
        <div class="container">
          
            <div class="mylist-tabs">
                <button class="mylist-tab active" data-tab="watched">
                    <i class="fas fa-check-circle"></i> İzlediklerim
                </button>
                <button class="mylist-tab" data-tab="favorites">
                    <i class="fas fa-heart"></i> Favorilerim
                </button>
                <button class="mylist-tab" data-tab="rated">
                    <i class="fas fa-star"></i> Değerlendirdiklerim
                </button>
            </div>

            
            <div class="mylist-content active" id="watched-content">
                <div class="mylist-header-actions">
                    <h2 class="mylist-subtitle">İzlediklerim</h2>
                </div>

                <div class="mylist-grid">
                    @foreach ($watchedMovies as $watchedMovie)
                        <div class="mylist-card" data-id="{{ $watchedMovie->movie->movie_id }}">
                            <div class="mylist-poster">
                                <img src="{{ asset($watchedMovie->movie->poster_url ) }}" alt="The Social Network">
                                <div class="mylist-overlay">
                                    <div class="mylist-actions">
                                        <button class="mylist-action-btn" title="Kaldır">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                        <a href="{{ route('movie.details', $watchedMovie->movie->movie_id) }}" class="mylist-action-btn" title="Detaya git">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
                                </div>
                                <span class="watch-badge">İzlendi</span>
                            </div>
                            <div class="mylist-info">
                                <h3 class="mylist-title">{{ $watchedMovie->movie->title }}</h3>
                                <div class="mylist-meta">
                                    <span class="watch-date">
                                        <i class="fas fa-calendar"></i> {{ $watchedMovie->movie->release_date }}
                                    </span>
                                </div>
                                <p class="mylist-note">{{ $watchedMovie->movie->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
  
            <div class="mylist-content" id="rated-content">
                <div class="mylist-header-actions">
                    <h2 class="mylist-subtitle">Değerlendirdiklerim</h2>
                </div>

                <div class="mylist-grid">
                    @foreach($myReviews as $reviewedMovie)
                        <div class="mylist-card">
                            <div class="mylist-poster">
                                <img src="{{ asset($reviewedMovie->movie->poster_url) }}" alt="{{ $reviewedMovie->movie->title }}">
                                <div class="mylist-overlay">
                                    <div class="mylist-actions">
                                        <a href="{{ route('movie.details', $reviewedMovie->movie->movie_id) }}" class="mylist-action-btn" title="Detaya git">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="mylist-info">
                                <h3 class="mylist-title">{{ $reviewedMovie->movie->title }}</h3>
                                <div class="mylist-meta">
                                    <span class="watch-date">
                                        <i class="fas fa-calendar"></i> {{ $reviewedMovie->movie->release_date }}
                                    </span>
                                </div>
                                <div class="priority-section">
                                    <span class="priority-label">Değerlendirmem :</span>
                                    <span class="priority-badge high">{{ $reviewedMovie->rating }}</span>
                                </div>
                                <p class="mylist-note">{{ $reviewedMovie->comment }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mylist-content" id="favorites-content">
                <div class="mylist-header-actions">
                    <h2 class="mylist-subtitle">Favorilerim</h2>
                </div>

                <div class="mylist-grid">
                    @foreach ($favoritedMovies as $favMovie)
                        <div class="mylist-card" data-id="{{ $favMovie->movie->movie_id }}">
                            <div class="mylist-poster">
                                <img src="{{ asset($favMovie->movie->poster_url) }}" alt="{{ $favMovie->movie->title }}">
                                <div class="mylist-overlay">
                                    <div class="mylist-actions">
                                        <button class="mylist-action-btn" title="Favorilerden Çıkar">
                                            <i class="fas fa-heart-broken"></i>
                                        </button>
                                        <a href="{{ route('movie.details', $favMovie->movie->movie_id) }}" class="mylist-action-btn" title="Detaya git">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
                                </div>
                                <span class="watch-badge favorite">Favori</span>
                            </div>
                            <div class="mylist-info">
                                <h3 class="mylist-title">{{ $favMovie->movie->title }}</h3>
                                <div class="mylist-meta">
                                    <span class="watch-date">
                                        <i class="fas fa-calendar"></i> {{ $favMovie->movie->release_date }}
                                    </span>
                                </div>
                                <p class="mylist-note">{{ $favMovie->movie->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endsection

@section('js')
{{-- Sekme Geçişleri --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.mylist-tab');
        const contents = document.querySelectorAll('.mylist-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');
                

                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(c => c.classList.remove('active'));
                
                this.classList.add('active');
                document.getElementById(tabName + '-content').classList.add('active');
            });
        });
    });
</script>
{{-- İzlediklerimden Kaldırma --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const removeButtons = document.querySelectorAll('.mylist-action-btn[title="Kaldır"]');

        removeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const mylistCard = this.closest('.mylist-card');
                const movieId = mylistCard.getAttribute('data-id');
                
                axios.post('{{ route('remove.watched.movie') }}', {
                    movie_id: movieId,
                })
                .then(response => {
                    if (response.data.success) {
                        mylistCard.remove();
                        Toastify({
                            text: response.data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                    } else {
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
                    Toastify({
                        text: "Bir hata oluştu. Lütfen tekrar deneyin.",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        stopOnFocus: true,
                    }).showToast();
                });
            });
        });
    });
</script>
{{-- Favorilerden Çıkarma --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const unfavoriteButtons = document.querySelectorAll('.mylist-action-btn[title="Favorilerden Çıkar"]');

        unfavoriteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const mylistCard = this.closest('.mylist-card');
                const movieId = mylistCard.getAttribute('data-id');

                axios.post('{{ route('unfavorite.movie') }}', {
                    movie_id: movieId,
                })
                .then(response => {
                    if (response.data.success) {
                        mylistCard.remove();
                        Toastify({
                            text: response.data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                    } else {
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
                    Toastify({
                        text: "Bir hata oluştu. Lütfen tekrar deneyin.",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",
                        stopOnFocus: true,
                    }).showToast();
                });
            });
        });
    });
</script>
@endsection
