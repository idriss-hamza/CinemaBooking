@extends('layouts.app')

@section('title', 'FourCinema - Home')

@section('content')
<!-- Hero Section with Featured Movie -->
@if($featuredFilms->count() > 0)
<section class="hero-section" style="position: relative; height: 70vh; overflow: hidden; margin: -2rem -1rem 3rem -1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    @php
        $heroFilm = $nowShowing->count() > 0 ? $nowShowing->first() : ($featuredFilms->count() > 0 ? $featuredFilms->first() : null);
        $backgroundUrl = $heroFilm ? $heroFilm->affiche : '';
    @endphp
    @if($heroFilm)
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-image: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('{{ $backgroundUrl }}'); background-size: cover; background-position: center; filter: blur(3px); transform: scale(1.1);"></div>
    <div style="position: relative; z-index: 1; height: 100%; display: flex; align-items: center; justify-content: center; text-align: center; color: white; padding: 2rem;">
        <div style="max-width: 800px;">
            <h1 style="font-size: 3.5rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 2px 2px 8px rgba(0,0,0,0.8);">{{ $heroFilm->titre }}</h1>
            <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.95; text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">{{ \Illuminate\Support\Str::limit($heroFilm->description, 150) }}</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('films.show', $heroFilm->id) }}" class="btn-primary" style="padding: 1rem 2rem; font-size: 1.125rem; text-decoration: none; display: inline-block; background: rgba(62, 124, 177, 0.9); backdrop-filter: blur(10px);">
                    Book Now
                </a>
                <button class="btn-primary" style="padding: 1rem 2rem; font-size: 1.125rem; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border: 2px solid white;" onclick="document.querySelector('#now-showing').scrollIntoView({behavior: 'smooth'})">
                    View All Movies
                </button>
            </div>
        </div>
    </div>
</section>
    @endif
@endif

<!-- Featured Movies Section -->
@if($featuredFilms->count() > 0)
<section class="featured-section" style="margin-bottom: 4rem;">
    <div style="text-align: center; margin-bottom: 2.5rem;">
        <h2 style="font-size: 2.25rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Featured Movies</h2>
        <p style="color: #666; font-size: 1rem;">Don't miss these blockbuster hits</p>
    </div>
    <div class="movie-grid">
        @foreach($featuredFilms->unique('titre') as $film)
            <div class="movie-card-enhanced" data-movie-title="{{ strtolower($film->titre) }}" data-movie-genre="{{ strtolower($film->genre) }}" onclick="window.location.href='{{ route('films.show', $film->id) }}'">
                <div class="movie-card-poster-enhanced">
                    <img src="{{ $film->affiche }}" alt="{{ $film->titre }}" onerror="this.src='{{ asset('assets/logo.png') }}'">
                    <div class="movie-rating-enhanced">{{ $film->rating }}</div>
                    <div class="movie-overlay">
                        <div class="movie-overlay-content">
                            <p class="movie-duration">{{ $film->duree }} min</p>
                            <p class="movie-director">{{ $film->director }}</p>
                        </div>
                    </div>
                </div>
                <div class="movie-card-info">
                    <h3>{{ $film->titre }}</h3>
                    <p class="genre-badge">{{ explode(',', $film->genre)[0] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Search and Filter Section -->
<section class="search-section" style="margin-bottom: 3rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; align-items: center;">
            <div style="position: relative;">
                <input type="text" id="movie-search" placeholder="Search for movies..." style="width: 100%; padding: 1rem 1rem 1rem 3rem; border: 2px solid #E5E5E5; border-radius: 50px; font-size: 1rem; outline: none; transition: all 0.3s;" onkeyup="filterMovies()">
                <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #777; font-size: 1.25rem;">🔍</span>
            </div>
            <div>
                <select id="genre-filter" onchange="filterByGenre()" style="width: 100%; padding: 1rem; border: 2px solid #E5E5E5; border-radius: 50px; font-size: 1rem; outline: none; background: white; cursor: pointer;">
                    <option value="">All Genres</option>
                    @foreach($allGenres as $genre)
                        <option value="{{ strtolower($genre) }}">{{ $genre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Now Showing Section -->
<section id="now-showing" class="movie-selection">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 2.25rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Now Showing</h2>
            <p style="color: #666; font-size: 1rem;">Book your tickets now and enjoy the best cinema experience</p>
        </div>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('films.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">
                    + Add Movie
                </a>
            @endif
        @endauth
    </div>
    
    @if($nowShowing->count() > 0)
        <div class="movie-grid" id="movie-grid-now-showing">
            @foreach ($nowShowing->unique('titre') as $film)
                <div class="movie-card-enhanced" data-movie-title="{{ strtolower($film->titre) }}" data-movie-genre="{{ strtolower($film->genre) }}" onclick="window.location.href='{{ route('films.show', $film->id) }}'">
                    <div class="movie-card-poster-enhanced">
                        <img src="{{ $film->affiche }}" alt="{{ $film->titre }}" onerror="this.src='{{ asset('assets/logo.png') }}'">
                        <div class="movie-rating-enhanced">{{ $film->rating }}</div>
                        <div class="movie-overlay">
                            <div class="movie-overlay-content">
                                <p class="movie-duration">{{ $film->duree }} min</p>
                                <p class="movie-director">{{ $film->director }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="movie-card-info">
                        <h3>{{ $film->titre }}</h3>
                        <p class="genre-badge">{{ explode(',', $film->genre)[0] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #888;">
            <p style="font-size: 1.125rem;">No movies currently showing. Check back soon!</p>
        </div>
    @endif
</section>

<!-- Coming Soon Section -->
@if($comingSoon->count() > 0)
<section id="coming-soon" class="movie-selection" style="margin-top: 4rem; padding-top: 4rem; border-top: 2px solid #E5E5E5;">
    <div style="margin-bottom: 2.5rem;">
        <h2 style="font-size: 2.25rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Coming Soon</h2>
        <p style="color: #666; font-size: 1rem;">Get ready for these exciting releases</p>
    </div>
    
    <div class="movie-grid" id="movie-grid-coming-soon">
        @foreach ($comingSoon->unique('titre')->take(8) as $film)
            <div class="movie-card-enhanced" data-movie-title="{{ strtolower($film->titre) }}" data-movie-genre="{{ strtolower($film->genre) }}" onclick="window.location.href='{{ route('films.show', $film->id) }}'">
                <div class="movie-card-poster-enhanced">
                    <img src="{{ $film->affiche }}" alt="{{ $film->titre }}" onerror="this.src='{{ asset('assets/logo.png') }}'">
                    <div class="movie-rating-enhanced">{{ $film->rating }}</div>
                    <div class="movie-overlay">
                        <div class="movie-overlay-content">
                            <p class="movie-duration">{{ $film->duree }} min</p>
                            <p class="movie-director">{{ $film->director }}</p>
                        </div>
                    </div>
                </div>
                <div class="movie-card-info">
                    <h3>{{ $film->titre }}</h3>
                    <p class="genre-badge">{{ explode(',', $film->genre)[0] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
function filterMovies() {
    const searchTerm = document.getElementById('movie-search').value.toLowerCase();
    const genreFilter = document.getElementById('genre-filter').value.toLowerCase();
    const movieCards = document.querySelectorAll('.movie-card-enhanced');
    
    movieCards.forEach(card => {
        const title = card.getAttribute('data-movie-title');
        const genre = card.getAttribute('data-movie-genre');
        
        const matchesSearch = !searchTerm || title.includes(searchTerm) || genre.includes(searchTerm);
        const matchesGenre = !genreFilter || genre.includes(genreFilter);
        
        if (matchesSearch && matchesGenre) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function filterByGenre() {
    filterMovies();
}
</script>
@endpush
