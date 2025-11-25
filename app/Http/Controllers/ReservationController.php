<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Check if admin is viewing all reservations (check route name)
        if (Auth::user()->isAdmin() && $request->route()->getName() === 'admin.reservations.index') {
            $reservations = Reservation::with(['user', 'seance.film', 'seance.salle.cinemaLocation'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            return view('admin.reservations.index', compact('reservations'));
        }
        
        // Regular user sees only their reservations
        $reservations = Reservation::where('user_id', Auth::id())
            ->with(['seance.film', 'seance.salle'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('reservations.index', compact('reservations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'seance_id' => 'required|exists:seances,id',
            'sieges_reserves' => 'required|string',
        ]);

        $seance = Seance::findOrFail($validated['seance_id']);
        
        // Check if seats are already reserved
        $selectedSeats = array_map('trim', explode(',', $validated['sieges_reserves']));
        
        $existingReservations = Reservation::where('seance_id', $seance->id)
            ->where('statut', '!=', 'annulee')
            ->get();
        
        $reservedSeats = [];
        foreach ($existingReservations as $reservation) {
            $seats = explode(',', $reservation->sieges_reserves);
            $reservedSeats = array_merge($reservedSeats, array_map('trim', $seats));
        }
        
        $conflicts = array_intersect($selectedSeats, $reservedSeats);
        if (count($conflicts) > 0) {
            return back()->withErrors(['sieges_reserves' => 'Some seats are already reserved: ' . implode(', ', $conflicts)]);
        }
        
        $montantTotal = count($selectedSeats) * $seance->prix;
        
        Reservation::create([
            'user_id' => Auth::id(),
            'seance_id' => $seance->id,
            'sieges_reserves' => $validated['sieges_reserves'],
            'montant_total' => $montantTotal,
            'date_reservation' => now(),
            'statut' => 'confirmee',
        ]);
        
        return redirect()->route('reservations.index')->with('success', 'Réservation effectuée avec succès!');
    }
}
