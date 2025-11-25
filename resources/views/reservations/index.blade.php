@extends('layouts.app')

@section('title', 'Mes Réservations')

@section('content')
<section class="movie-selection">
    <h2>Mes Réservations</h2>
    
    @if($reservations->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-top: 2rem;">
            @foreach ($reservations as $reservation)
                <div style="border: 1px solid #E5E5E5; border-radius: 8px; padding: 1.5rem; background: white;">
                    <h3>{{ $reservation->seance->film->titre }}</h3>
                    <div class="summary-row">
                        <span><strong>Date & Heure:</strong></span>
                        <span>{{ \Carbon\Carbon::parse($reservation->seance->date_heure)->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Salle:</strong></span>
                        <span>{{ $reservation->seance->salle->nom }}</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Sièges:</strong></span>
                        <span>{{ $reservation->sieges_reserves }}</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Montant Total:</strong></span>
                        <span>{{ $reservation->montant_total }} DT</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Statut:</strong></span>
                        <span>{{ ucfirst($reservation->statut) }}</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Date de réservation:</strong></span>
                        <span>{{ \Carbon\Carbon::parse($reservation->date_reservation)->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p style="text-align: center; padding: 2rem; color: #888;">Aucune réservation trouvée.</p>
    @endif
</section>
@endsection

