@extends('layout.main')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Vizyondaki Filmler</h1>
            <p class="page-subtitle">Beyaz perdede ki filmleri keşfedin</p>
        </div>
    </section>

    <section class="halls-section">
        <div class="container">
            @foreach ($movies as $movie)
                <div class="hall-card">
                    <div class="hall-image">
                        <img src="{{ asset($movie->poster_url) }}" alt="IMAX Salon">
                        <div class="hall-badge premium">
                            <i class="fas fa-star"></i> {{ $movie->imdb_score }}
                        </div>
                    </div>
                    <div class="hall-content">
                        <div class="hall-header">
                            <div>
                                <h2 class="hall-title">{{ $movie->title }}</h2>
                                <p class="hall-subtitle">{{ $movie->description }}</p>
                            </div>
                            <div class="hall-capacity">
                                <i class="fas fa-film"></i>
                            </div>
                        </div>
                        
                        <div class="hall-features">
                            @foreach ($movie->actors->where('role', 'actor') as $actor)
                                <div class="cast-card">
                                    <div class="cast-image">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($actor->name . ' ' . $actor->surname) }}&amp;size=200&amp;background=e50914&amp;color=fff" alt="Oyuncu">
                                    </div>
                                    <h4 class="cast-name">{{ $actor->name }} {{ $actor->surname }}</h4>
                                </div>
                            @endforeach
                        </div>

                        <div class="hall-info-grid">
                            <div class="hall-genres-div">
                                @foreach ($movie->genres as $genre)
                                    <div class="info-box">
                                        <span>{{ $genre->genre }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="hall-actions">
                                <a href="{{ route('movie.details', $movie->movie_id) }}" class="btn-spec" style="width: 100%;">
                                    <i class="fas fa-ticket-alt"></i> Detaya git
                                </a>
                            </div>
                        </div>

                        
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection()