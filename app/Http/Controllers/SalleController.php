<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use App\Models\CinemaLocation;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::with(['cinemaLocation', 'sieges', 'seances'])->get();
        return view('salles.index', compact('salles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cinemaLocations = CinemaLocation::all();
        return view('salles.create', compact('cinemaLocations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'cinema_location_id' => 'nullable|exists:cinema_locations,id',
        ]);

        Salle::create($validated);

        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Salle $salle)
    {
        $salle->load(['cinemaLocation', 'sieges', 'seances.film']);
        return view('salles.show', compact('salle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salle $salle)
    {
        $cinemaLocations = CinemaLocation::all();
        return view('salles.edit', compact('salle', 'cinemaLocations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'cinema_location_id' => 'nullable|exists:cinema_locations,id',
        ]);

        $salle->update($validated);

        return redirect()->route('salles.index')->with('success', 'Salle mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('salles.index')->with('success', 'Salle supprimée avec succès');
    }
}
