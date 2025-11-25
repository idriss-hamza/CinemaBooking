@extends('layouts.app')

@section('title', 'All Bookings - Admin - FourCinema')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">All Bookings</h1>
            <p style="color: #666; font-size: 1rem;">View and manage all reservations</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" style="color: #3E7CB1; text-decoration: none; font-weight: 500;">← Back to Dashboard</a>
    </div>

    @if($reservations->count() > 0)
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f5f5f5;">
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">ID</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">User</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Movie</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Cinema</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Hall</th>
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
                                <td style="padding: 1rem;">#{{ $reservation->id }}</td>
                                <td style="padding: 1rem;">
                                    <div>{{ $reservation->user->username }}</div>
                                    <small style="color: #666;">{{ $reservation->user->email }}</small>
                                </td>
                                <td style="padding: 1rem;">{{ $reservation->seance->film->titre }}</td>
                                <td style="padding: 1rem;">
                                    {{ $reservation->seance->salle->cinemaLocation->name ?? 'N/A' }}
                                    <br>
                                    <small style="color: #666;">{{ $reservation->seance->salle->cinemaLocation->city ?? '' }}</small>
                                </td>
                                <td style="padding: 1rem;">{{ $reservation->seance->salle->nom }}</td>
                                <td style="padding: 1rem;">
                                    {{ \Carbon\Carbon::parse($reservation->seance->date_heure)->format('M d, Y') }}
                                    <br>
                                    <small style="color: #666;">{{ \Carbon\Carbon::parse($reservation->seance->date_heure)->format('H:i') }}</small>
                                </td>
                                <td style="padding: 1rem;">{{ $reservation->sieges_reserves }}</td>
                                <td style="padding: 1rem; font-weight: 600;">{{ number_format($reservation->montant_total, 2) }} DT</td>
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
        </div>
    @else
        <div style="background: white; padding: 3rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <p style="color: #666; font-size: 1.125rem;">No reservations found.</p>
        </div>
    @endif
</div>
@endsection

