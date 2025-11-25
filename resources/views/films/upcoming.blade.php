@extends('layouts.app')

@section('title', 'Coming Soon - FourCinema')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 style="font-size: 3rem; font-weight: 700; color: #1a1a1a; margin-bottom: 1rem;">Coming Soon</h1>
        <p style="color: #666; font-size: 1.125rem;">Get ready for these exciting releases</p>
    </div>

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

    @if($upcomingFilms->count() > 0)
        <div class="movie-grid" id="movie-grid-upcoming">
            @foreach ($upcomingFilms->unique('titre') as $film)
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
                        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%); display: flex; align-items: flex-end; justify-content: center; padding: 1rem;">
                            <span style="background: rgba(255,255,255,0.9); color: #1a1a1a; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem;">Coming Soon</span>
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
        <div style="text-align: center; padding: 4rem; background: white; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <p style="font-size: 1.25rem; color: #888;">No upcoming movies at the moment. Check back soon!</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
function filterMovies() {
    const searchTerm = document.getElementById('movie-search').value.toLowerCase();
    const genreFilter = document.getElementById('genre-filter').value.toLowerCase();
    const movieCards = document.querySelectorAll('#movie-grid-upcoming .movie-card-enhanced');
    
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
@endsection

