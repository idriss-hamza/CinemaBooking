<?php

namespace App\Http\Controllers;

use App\Models\CinemaLocation;
use App\Models\Film;
use App\Models\Seance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CinemaLocationController extends Controller
{
    public function index()
    {
        $locations = CinemaLocation::all();
        return view('cinemas.index', compact('locations'));
    }

    public function show(CinemaLocation $cinemaLocation, Request $request)
    {
        $selectedDate = $request->get('selected_date');
        $selectedFilmId = $request->get('selected_film');
        $selectedSeanceId = $request->get('selected_seance');
        
        // Get all films showing at this cinema
        $salleIds = $cinemaLocation->salles->pluck('id');
        $allSeances = Seance::whereIn('salle_id', $salleIds)
            ->with(['film', 'salle'])
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure')
            ->get();
        
        // Get unique films
        $films = $allSeances->pluck('film')->unique('id')->values();
        
        // Group showtimes by date and film
        $seancesByDateAndFilm = [];
        $availableDates = [];
        
        foreach ($allSeances as $seance) {
            $dateKey = Carbon::parse($seance->date_heure)->format('Y-m-d');
            $filmId = $seance->film_id;
            
            if (!in_array($dateKey, $availableDates)) {
                $availableDates[] = $dateKey;
            }
            
            if (!isset($seancesByDateAndFilm[$dateKey])) {
                $seancesByDateAndFilm[$dateKey] = [];
            }
            
            if (!isset($seancesByDateAndFilm[$dateKey][$filmId])) {
                $seancesByDateAndFilm[$dateKey][$filmId] = [];
            }
            
            $seancesByDateAndFilm[$dateKey][$filmId][] = [
                'id' => $seance->id,
                'time' => Carbon::parse($seance->date_heure)->format('H:i'),
                'display_time' => Carbon::parse($seance->date_heure)->format('g:i A'),
                'salle' => $seance->salle->nom,
                'prix' => $seance->prix,
                'date_heure' => $seance->date_heure,
            ];
        }
        
        sort($availableDates);
        
        // Get selected seance if provided
        $selectedSeance = null;
        $selectedFilm = null;
        if ($selectedSeanceId) {
            $selectedSeance = Seance::with(['film', 'salle'])->find($selectedSeanceId);
            $selectedFilm = $selectedSeance->film;
        } elseif ($selectedFilmId) {
            $selectedFilm = Film::find($selectedFilmId);
        }
        
        return view('cinemas.show', compact(
            'cinemaLocation',
            'films',
            'availableDates',
            'seancesByDateAndFilm',
            'selectedDate',
            'selectedFilm',
            'selectedSeance',
            'selectedSeanceId'
        ));
    }
}
