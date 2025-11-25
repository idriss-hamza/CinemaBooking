@extends('layouts.app')

@section('title', $film->titre . ' - FourCinema')

@section('content')
<section id="movie-info" class="movie-info">
    <div class="movie-poster">
        <img src="{{ $film->affiche }}" alt="{{ $film->titre }}" onerror="this.onerror=null; this.src='{{ asset('assets/logo.png') }}'; this.style.objectFit='contain'; this.style.padding='2rem';">
    </div>

    <div class="movie-details">
        <h1>{{ $film->titre }}</h1>
        <div class="movie-meta">
            <span class="movie-length">{{ $film->duree }} Minutes</span>
            <span class="movie-genre">{{ $film->genre }}</span>
        </div>
        <div class="rating">
            <div class="rating-circle imdb">{{ $film->rating }}</div>
            <span>IMDb</span>
        </div>
        
        <div class="movie-description">
            <p>{{ $film->description }}</p>
        </div>
        
        @if($film->trailer)
        <div class="movie-trailer" style="margin-top: 2rem;">
            <h3 style="margin-bottom: 1rem; font-size: 1.25rem; font-weight: 600;">Watch Trailer</h3>
            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                <iframe src="{{ $film->trailer }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></iframe>
            </div>
        </div>
        @endif
        <div class="movie-crew">
            <h3>Director</h3>
            <p>{{ $film->director }}</p>
        </div>
        <div class="movie-cast">
            <h3>Cast</h3>
            <p>{{ $film->cast }}</p>
        </div>
        @auth
            @if(auth()->user()->isAdmin())
                <div style="margin-top: 2rem;">
                    <a href="{{ route('films.edit', $film->id) }}" class="btn-primary" style="text-decoration: none; display: inline-block; margin-right: 1rem;">
                        Modifier
                    </a>
                    <form action="{{ route('films.destroy', $film->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-primary" style="background-color: #f44336;" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce film?')">
                            Supprimer
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>
</section>

@if(isset($isUpcoming) && $isUpcoming)
<section id="date-time" class="date-time-selection" style="text-align: center; padding: 3rem; background: #f5f5f5; border-radius: 0.75rem; margin: 2rem 0;">
    <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 1rem;">Coming Soon</h2>
    <p style="color: #666; font-size: 1.125rem; margin-bottom: 1rem;">This movie is coming soon. Booking will be available once showtimes are scheduled.</p>
    <p style="color: #888; font-size: 0.875rem;">Check back soon for available showtimes and dates!</p>
</section>
@else
<section id="date-time" class="date-time-selection">
    @if(count($cinemasWithShowtimes) == 0)
        <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 0.75rem; margin: 2rem 0;">
            <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 1rem;">Now Showing</h2>
            <p style="color: #666; font-size: 1.125rem; margin-bottom: 1rem;">This movie is now showing. Showtimes will be available soon.</p>
            <p style="color: #888; font-size: 0.875rem;">Please check back later for available showtimes and booking options.</p>
        </div>
    @else
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Book Your Tickets</h2>
        <p style="color: #666; font-size: 1rem;">Choose your cinema, date, and showtime</p>
    </div>
    
    <!-- Cinema Selector -->
    <div style="margin-bottom: 2.5rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #1a1a1a;">Select Cinema</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem;">
            @foreach($cinemaLocations as $cinema)
                @if(in_array($cinema->id, $cinemasWithShowtimes))
                    @php
                        $isSelected = $selectedCinema && $selectedCinema->id == $cinema->id;
                    @endphp
                    <div class="cinema-selector-card {{ $isSelected ? 'selected' : '' }}" 
                         onclick="window.location.href='{{ route('films.show', ['film' => $film->id, 'selected_cinema' => $cinema->id]) }}#date-time'"
                         style="padding: 1.5rem; border: 2px solid {{ $isSelected ? '#3E7CB1' : '#E5E5E5' }}; border-radius: 0.75rem; background: {{ $isSelected ? 'rgba(62, 124, 177, 0.05)' : 'white' }}; cursor: pointer; transition: all 0.3s ease;">
                        <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">{{ $cinema->name }}</h4>
                        <p style="color: #666; font-size: 0.875rem; margin-bottom: 0.25rem;">{{ $cinema->city }}</p>
                        <p style="color: #666; font-size: 0.875rem;">{{ $cinema->salles->count() }} Screens</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    @if($selectedCinema)
        <!-- Date Selector -->
        @php
            $cinemaDates = [];
            if (isset($seancesByCinemaAndDate[$selectedCinema->id])) {
                $cinemaDates = array_keys($seancesByCinemaAndDate[$selectedCinema->id]);
                sort($cinemaDates);
            }
        @endphp
        
        @if(count($cinemaDates) > 0)
            <div class="date-selector-wrapper" style="margin-bottom: 3rem;">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: #1a1a1a;">Select Date</h3>
                <div class="date-selector">
                    @foreach ($cinemaDates as $dateKey)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($dateKey);
                            $dayName = $carbonDate->format('D');
                            $dayNumber = $carbonDate->format('j');
                            $monthName = $carbonDate->format('M');
                            $isSelected = $selectedDate === $dateKey;
                            $isToday = $carbonDate->isToday();
                            $isTomorrow = $carbonDate->isTomorrow();
                        @endphp
                        <div class="date-item {{ $isSelected ? 'selected' : '' }} {{ $isToday ? 'today' : '' }}" 
                             onclick="window.location.href='{{ route('films.show', ['film' => $film->id, 'selected_cinema' => $selectedCinema->id, 'selected_date' => $dateKey]) }}#date-time'">
                            @if($isToday)
                                <div class="date-label">Today</div>
                            @elseif($isTomorrow)
                                <div class="date-label">Tomorrow</div>
                            @else
                                <div class="date-day">{{ $dayName }}</div>
                            @endif
                            <div class="date-number">{{ $dayNumber }}</div>
                            <div class="date-month">{{ $monthName }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($selectedDate && isset($seancesByCinemaAndDate[$selectedCinema->id][$selectedDate]))
                <!-- Showtimes by Hall -->
                <div class="showtimes-container">
                    @php
                        $seancesForDate = $seancesByCinemaAndDate[$selectedCinema->id][$selectedDate];
                        $seancesBySalle = [];
                        foreach ($seancesForDate as $seanceInfo) {
                            $salleName = $seanceInfo['salle'];
                            if (!isset($seancesBySalle[$salleName])) {
                                $seancesBySalle[$salleName] = [];
                            }
                            $seancesBySalle[$salleName][] = $seanceInfo;
                        }
                    @endphp

                    @foreach ($seancesBySalle as $salleName => $salleSeances)
                        <div class="cinema-showtimes">
                            <div class="cinema-header">
                                <h3>{{ $salleName }}</h3>
                                <span class="cinema-price">{{ $salleSeances[0]['prix'] }} DT</span>
                            </div>
                            <div class="showtimes-grid">
                                @foreach ($salleSeances as $seanceInfo)
                                    @php
                                        $isSelected = $selectedSeanceId == $seanceInfo['id'];
                                    @endphp
                                    <div class="showtime-button {{ $isSelected ? 'selected' : '' }}" 
                                         onclick="window.location.href='{{ route('films.show', ['film' => $film->id, 'selected_cinema' => $selectedCinema->id, 'selected_date' => $selectedDate, 'selected_seance' => $seanceInfo['id']]) }}#date-time'">
                                        <span class="showtime-time">{{ $seanceInfo['display_time'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($selectedSeance)
                    <div style="margin-top: 4rem;">
                        @include('films.seat-selection', ['seance' => $selectedSeance, 'film' => $film])
                    </div>
                @endif
            @else
                <div class="select-date-prompt">
                    <p>Please select a date to view available showtimes</p>
                </div>
            @endif
        @else
            <div class="select-date-prompt">
                <p>No showtimes available for this cinema</p>
            </div>
        @endif
    @else
        <div class="select-date-prompt">
            <p>Please select a cinema to view available dates and showtimes</p>
        </div>
    @endif
    @endif
</section>
@endif
@endsection

@push('scripts')
<script>
// Scripts are in the seat-selection partial
</script>
@endpush
