<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Reservation;
use App\Models\Film;
use App\Models\Salle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SeanceController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Seance $seance)
    {
        $seance->load(['film', 'salle.sieges']);
        
        // Get reserved seats for this showtime
        $reservations = Reservation::where('seance_id', $seance->id)
            ->where('statut', '!=', 'annulee')
            ->get();
        
        $reservedSeats = [];
        foreach ($reservations as $reservation) {
            $seats = explode(',', $reservation->sieges_reserves);
            $reservedSeats = array_merge($reservedSeats, array_map('trim', $seats));
        }
        
        return view('seances.show', compact('seance', 'reservedSeats'));
    }

    // Other methods for admin CRUD operations...
    public function index()
    {
        $seances = Seance::with(['film', 'salle'])->orderBy('date_heure')->get();
        return view('seances.index', compact('seances'));
    }

    public function create()
    {
        $films = Film::all();
        $salles = Salle::with('cinemaLocation')->get();
        return view('seances.create', compact('films', 'salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'required|exists:films,id',
            'salle_id' => 'required|exists:salles,id',
            'date_heure' => 'required|date|after:now',
            'prix' => 'required|numeric|min:0',
        ]);

        Seance::create($validated);

        return redirect()->route('seances.index')->with('success', 'Séance créée avec succès');
    }

    public function edit(Seance $seance)
    {
        $films = Film::all();
        $salles = Salle::with('cinemaLocation')->get();
        return view('seances.edit', compact('seance', 'films', 'salles'));
    }

    public function update(Request $request, Seance $seance)
    {
        $validated = $request->validate([
            'film_id' => 'required|exists:films,id',
            'salle_id' => 'required|exists:salles,id',
            'date_heure' => 'required|date',
            'prix' => 'required|numeric|min:0',
        ]);

        $seance->update($validated);

        return redirect()->route('seances.index')->with('success', 'Séance mise à jour avec succès');
    }

    public function destroy(Seance $seance)
    {
        $seance->delete();
        return redirect()->route('seances.index')->with('success', 'Séance supprimée avec succès');
    }
}
