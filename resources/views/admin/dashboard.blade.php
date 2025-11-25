@extends('layouts.app')

@section('title', 'Admin Dashboard - FourCinema')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Admin Dashboard</h1>
        <p style="color: #666; font-size: 1rem;">Manage your cinema operations</p>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 2.5rem; font-weight: 700; color: #3E7CB1; margin-bottom: 0.5rem;">{{ $totalReservations }}</div>
            <div style="color: #666; font-size: 1rem;">Total Reservations</div>
        </div>
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 2.5rem; font-weight: 700; color: #3E7CB1; margin-bottom: 0.5rem;">{{ $totalFilms }}</div>
            <div style="color: #666; font-size: 1rem;">Total Movies</div>
        </div>
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="font-size: 2.5rem; font-weight: 700; color: #3E7CB1; margin-bottom: 0.5rem;">{{ $totalSeances }}</div>
            <div style="color: #666; font-size: 1rem;">Upcoming Showtimes</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 3rem;">
        <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; color: #1a1a1a;">Quick Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="{{ route('films.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block; text-align: center; padding: 1rem;">
                + Add Movie
            </a>
            <a href="{{ route('seances.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block; text-align: center; padding: 1rem;">
                + Add Showtime
            </a>
            <a href="{{ route('salles.index') }}" class="btn-primary" style="text-decoration: none; display: inline-block; text-align: center; padding: 1rem;">
                Manage Halls
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="btn-primary" style="text-decoration: none; display: inline-block; text-align: center; padding: 1rem;">
                View All Bookings
            </a>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.5rem; font-weight: 600; color: #1a1a1a;">Recent Reservations</h2>
            <a href="{{ route('admin.reservations.index') }}" style="color: #3E7CB1; text-decoration: none; font-weight: 500;">View All →</a>
        </div>
        
        @if($reservations->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f5f5f5;">
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">User</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Movie</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Showtime</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Seats</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Amount</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Status</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                            <tr style="border-bottom: 1px solid #E5E5E5;">
                                <td style="padding: 1rem;">{{ $reservation->user->username }}</td>
                                <td style="padding: 1rem;">{{ $reservation->seance->film->titre }}</td>
                                <td style="padding: 1rem;">
                                    {{ \Carbon\Carbon::parse($reservation->seance->date_heure)->format('M d, Y H:i') }}
                                    <br>
                                    <small style="color: #666;">{{ $reservation->seance->salle->nom }}</small>
                                </td>
                                <td style="padding: 1rem;">{{ $reservation->sieges_reserves }}</td>
                                <td style="padding: 1rem;">{{ number_format($reservation->montant_total, 2) }} DT</td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-size: 0.875rem; 
                                        background: {{ $reservation->statut === 'confirmee' ? '#4CAF50' : ($reservation->statut === 'en_attente' ? '#FF9800' : '#f44336') }};
                                        color: white;">
                                        {{ ucfirst($reservation->statut) }}
                                    </span>
                                </td>
                                <td style="padding: 1rem;">{{ \Carbon\Carbon::parse($reservation->date_reservation)->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align: center; color: #666; padding: 2rem;">No reservations yet.</p>
        @endif
    </div>
</div>
@endsection

