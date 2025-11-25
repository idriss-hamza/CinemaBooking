@extends('layouts.app')

@section('title', 'Manage Showtimes - Admin - FourCinema')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Manage Showtimes</h1>
            <p style="color: #666; font-size: 1rem;">View and manage all movie showtimes</p>
        </div>
        <a href="{{ route('seances.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">
            + Add Showtime
        </a>
    </div>

    @if($seances->count() > 0)
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f5f5f5;">
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">ID</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Movie</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Hall</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Date & Time</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Price</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #1a1a1a; border-bottom: 2px solid #E5E5E5;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seances as $seance)
                            <tr style="border-bottom: 1px solid #E5E5E5;">
                                <td style="padding: 1rem;">#{{ $seance->id }}</td>
                                <td style="padding: 1rem;">{{ $seance->film->titre }}</td>
                                <td style="padding: 1rem;">{{ $seance->salle->nom }}</td>
                                <td style="padding: 1rem;">
                                    {{ \Carbon\Carbon::parse($seance->date_heure)->format('M d, Y') }}
                                    <br>
                                    <small style="color: #666;">{{ \Carbon\Carbon::parse($seance->date_heure)->format('H:i') }}</small>
                                </td>
                                <td style="padding: 1rem; font-weight: 600;">{{ number_format($seance->prix, 2) }} DT</td>
                                <td style="padding: 1rem;">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('seances.edit', $seance->id) }}" style="padding: 0.5rem 1rem; background: #3E7CB1; color: white; text-decoration: none; border-radius: 0.25rem; font-size: 0.875rem;">Edit</a>
                                        <form action="{{ route('seances.destroy', $seance->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="padding: 0.5rem 1rem; background: #f44336; color: white; border: none; border-radius: 0.25rem; font-size: 0.875rem; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div style="background: white; padding: 3rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <p style="color: #666; font-size: 1.125rem; margin-bottom: 1rem;">No showtimes found.</p>
            <a href="{{ route('seances.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">
                Create First Showtime
            </a>
        </div>
    @endif
</div>
@endsection

