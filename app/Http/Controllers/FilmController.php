<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Seance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Film::query();
        
        // Filter by genre if provided
        if ($request->has('genre') && $request->genre) {
            $query->where('genre', 'like', '%' . $request->genre . '%');
        }
        
        $films = $query->get();
        
        // Get unique genres for filter
        $allGenres = Film::select('genre')->get()
            ->flatMap(function($film) {
                return explode(',', $film->genre);
            })
            ->map(function($genre) {
                return trim($genre);
            })
            ->unique()
            ->sort()
            ->values();
        
        // Get movies with upcoming showtimes (for reference)
        $nowShowingIds = \App\Models\Seance::where('date_heure', '>=', now())
            ->where('date_heure', '<=', now()->addDays(14))
            ->distinct()
            ->pluck('film_id')
            ->unique()
            ->values()
            ->toArray();
        
        // Get all "now_showing" movies (based on status field)
        // Also include movies that have showtimes scheduled (even if status is null/not set)
        $allNowShowing = Film::where(function($query) use ($nowShowingIds) {
                $query->where('status', 'now_showing')
                      ->orWhere(function($q) use ($nowShowingIds) {
                          // Include movies with showtimes even if status is not explicitly set
                          if (!empty($nowShowingIds)) {
                              $q->whereIn('id', $nowShowingIds)
                                ->where(function($subQ) {
                                    $subQ->whereNull('status')
                                         ->orWhere('status', '!=', 'upcoming')
                                         ->orWhere('status', '!=', 'archived');
                                });
                          }
                      });
            })
            ->where('status', '!=', 'archived')
            ->get()
            ->unique('titre')
            ->values();
        
        // Get featured movies (random 3 from Now Showing, or all if less than 3)
        $featuredFilms = $allNowShowing->count() >= 3 
            ? $allNowShowing->random(3) 
            : $allNowShowing;
        
        // Remove featured films from now showing to avoid duplicates
        $featuredIds = $featuredFilms->pluck('id')->toArray();
        $featuredTitres = $featuredFilms->pluck('titre')->toArray();
        $nowShowing = $allNowShowing->filter(function($film) use ($featuredIds, $featuredTitres) {
            return !in_array($film->id, $featuredIds) && !in_array($film->titre, $featuredTitres);
        })->values();
        
        // Get upcoming movies (only those explicitly marked as "upcoming")
        $comingSoon = Film::where('status', 'upcoming')
            ->get()
            ->unique('titre')
            ->values();
        
        return view('films.index', compact('films', 'allGenres', 'featuredFilms', 'nowShowing', 'comingSoon'));
    }

    /**
     * Display upcoming movies page.
     */
    public function upcoming()
    {
        // Get only movies explicitly marked as "upcoming"
        $upcomingFilms = Film::where('status', 'upcoming')
            ->get()
            ->unique('titre')
            ->values();
        
        // Get unique genres for filter
        $allGenres = Film::select('genre')->get()
            ->flatMap(function($film) {
                return explode(',', $film->genre);
            })
            ->map(function($genre) {
                return trim($genre);
            })
            ->unique()
            ->sort()
            ->values();
        
        return view('films.upcoming', compact('upcomingFilms', 'allGenres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('films.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'affiche' => 'nullable|url',
            'trailer' => 'nullable|url',
            'rating' => 'nullable|string|max:10',
            'genre' => 'nullable|string|max:50',
            'director' => 'required|string|max:255',
            'cast' => 'required|string|max:255',
            'status' => 'nullable|in:now_showing,upcoming,archived',
        ]);

        Film::create($validated);

        return redirect()->route('films.index')->with('success', 'Film créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Film $film, Request $request)
    {
        $selectedCinemaId = $request->get('selected_cinema');
        $selectedDate = $request->get('selected_date');
        $selectedSeanceId = $request->get('selected_seance');
        
        // Get all cinema locations
        $cinemaLocations = \App\Models\CinemaLocation::all();
        
        // Get all future showtimes for this film
        $allSeancesQuery = Seance::where('film_id', $film->id)
            ->with(['salle.cinemaLocation', 'film'])
            ->where('date_heure', '>=', now());
        
        // Filter by cinema if selected
        if ($selectedCinemaId) {
            $salleIds = \App\Models\Salle::where('cinema_location_id', $selectedCinemaId)->pluck('id');
            $allSeancesQuery->whereIn('salle_id', $salleIds);
        }
        
        $allSeances = $allSeancesQuery->orderBy('date_heure')->get();

        // Group showtimes by cinema, then by date
        $seancesByCinemaAndDate = [];
        $availableDates = [];
        $cinemasWithShowtimes = [];
        
        foreach ($allSeances as $seance) {
            $cinemaLocation = $seance->salle->cinemaLocation;
            if (!$cinemaLocation) continue;
            
            $cinemaId = $cinemaLocation->id;
            $dateKey = Carbon::parse($seance->date_heure)->format('Y-m-d');
            
            if (!in_array($cinemaId, $cinemasWithShowtimes)) {
                $cinemasWithShowtimes[] = $cinemaId;
            }
            
            if (!in_array($dateKey, $availableDates)) {
                $availableDates[] = $dateKey;
            }
            
            if (!isset($seancesByCinemaAndDate[$cinemaId])) {
                $seancesByCinemaAndDate[$cinemaId] = [];
            }
            
            if (!isset($seancesByCinemaAndDate[$cinemaId][$dateKey])) {
                $seancesByCinemaAndDate[$cinemaId][$dateKey] = [];
            }
            
            $seancesByCinemaAndDate[$cinemaId][$dateKey][] = [
                'id' => $seance->id,
                'time' => Carbon::parse($seance->date_heure)->format('H:i'),
                'formatted_time' => Carbon::parse($seance->date_heure)->format('H:i'),
                'display_time' => Carbon::parse($seance->date_heure)->format('g:i A'),
                'salle' => $seance->salle->nom,
                'prix' => $seance->prix,
                'date_heure' => $seance->date_heure,
            ];
        }
        
        sort($availableDates);
        
        // Get selected seance if provided
        $selectedSeance = null;
        $selectedCinema = null;
        if ($selectedSeanceId) {
            $selectedSeance = Seance::with(['salle.sieges', 'salle.cinemaLocation', 'film'])
                ->find($selectedSeanceId);
            if ($selectedSeance && $selectedSeance->salle->cinemaLocation) {
                $selectedCinema = $selectedSeance->salle->cinemaLocation;
            }
        } elseif ($selectedCinemaId) {
            $selectedCinema = \App\Models\CinemaLocation::find($selectedCinemaId);
        }

        // Check if movie is upcoming (no booking allowed)
        // Only mark as upcoming if:
        // 1. Status is explicitly "upcoming", OR
        // 2. Status is not "now_showing" AND there are no showtimes
        $isUpcoming = $film->status === 'upcoming' || ($allSeances->count() === 0 && $film->status !== 'now_showing' && $film->status !== 'archived');

        return view('films.show', compact(
            'film',
            'cinemaLocations',
            'cinemasWithShowtimes',
            'seancesByCinemaAndDate',
            'availableDates',
            'selectedCinema',
            'selectedDate',
            'selectedSeance',
            'selectedSeanceId',
            'isUpcoming'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duree' => 'required|integer|min:1',
            'affiche' => 'nullable|url',
            'trailer' => 'nullable|url',
            'rating' => 'nullable|string|max:10',
            'genre' => 'nullable|string|max:50',
            'director' => 'required|string|max:255',
            'cast' => 'required|string|max:255',
            'status' => 'nullable|in:now_showing,upcoming,archived',
        ]);

        $film->update($validated);

        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès');
    }
}
