@extends('layouts.app')

@section('title', 'Manage Halls - Admin - FourCinema')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Manage Halls</h1>
            <p style="color: #666; font-size: 1rem;">View and manage all cinema halls</p>
        </div>
        <a href="{{ route('salles.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">
            + Add Hall
        </a>
    </div>

    @if($salles->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem;">
            @foreach($salles as $salle)
                <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <h3 style="font-size: 1.5rem; font-weight: 600; color: #1a1a1a; margin-bottom: 0.5rem;">{{ $salle->nom }}</h3>
                            @if($salle->cinemaLocation)
                                <p style="color: #666; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    <strong>Cinema:</strong> {{ $salle->cinemaLocation->name }}
                                </p>
                                <p style="color: #666; font-size: 0.875rem;">
                                    <strong>Location:</strong> {{ $salle->cinemaLocation->city }}
                                </p>
                            @else
                                <p style="color: #999; font-size: 0.875rem;">No cinema location assigned</p>
                            @endif
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 0.5rem;">
                        <div>
                            <div style="font-size: 0.875rem; color: #666; margin-bottom: 0.25rem;">Capacity</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #3E7CB1;">{{ $salle->capacite }}</div>
                        </div>
                        <div>
                            <div style="font-size: 0.875rem; color: #666; margin-bottom: 0.25rem;">Seats</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: #3E7CB1;">{{ $salle->sieges->count() }}</div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <div style="font-size: 0.875rem; color: #666; margin-bottom: 0.25rem;">Upcoming Showtimes</div>
                        <div style="font-size: 1.125rem; font-weight: 600; color: #1a1a1a;">
                            {{ $salle->seances->where('date_heure', '>=', now())->count() }}
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                        <a href="{{ route('salles.edit', $salle->id) }}" style="flex: 1; text-align: center; padding: 0.75rem; background: #3E7CB1; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 500;">Edit</a>
                        <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="width: 100%; padding: 0.75rem; background: #f44336; color: white; border: none; border-radius: 0.5rem; font-weight: 500; cursor: pointer;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="background: white; padding: 3rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
            <p style="color: #666; font-size: 1.125rem; margin-bottom: 1rem;">No halls found.</p>
            <a href="{{ route('salles.create') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">
                Create First Hall
            </a>
        </div>
    @endif
</div>
@endsection

