@extends('layouts.app')

@section('title', 'Edit Showtime - Admin - FourCinema')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Edit Showtime</h1>
        <p style="color: #666; font-size: 1rem;">Update showtime information</p>
    </div>

    <form action="{{ route('seances.update', $seance->id) }}" method="POST" style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Movie *</label>
            <select name="film_id" required style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                <option value="">Select a movie</option>
                @foreach($films as $film)
                    <option value="{{ $film->id }}" {{ old('film_id', $seance->film_id) == $film->id ? 'selected' : '' }}>{{ $film->titre }}</option>
                @endforeach
            </select>
            @error('film_id')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Hall *</label>
            <select name="salle_id" required style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                <option value="">Select a hall</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}" {{ old('salle_id', $seance->salle_id) == $salle->id ? 'selected' : '' }}>
                        {{ $salle->nom }} - {{ $salle->cinemaLocation->name ?? 'N/A' }}
                    </option>
                @endforeach
            </select>
            @error('salle_id')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Date & Time *</label>
            <input type="datetime-local" name="date_heure" value="{{ old('date_heure', \Carbon\Carbon::parse($seance->date_heure)->format('Y-m-d\TH:i')) }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('date_heure')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Price (DT) *</label>
            <input type="number" name="prix" value="{{ old('prix', $seance->prix) }}" required min="0" step="0.01"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('prix')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn-primary" style="flex: 1;">Update Showtime</button>
            <a href="{{ route('seances.index') }}" style="flex: 1; text-align: center; padding: 0.75rem; background: #f5f5f5; color: #1a1a1a; text-decoration: none; border-radius: 0.5rem; font-weight: 500;">Cancel</a>
        </div>
    </form>
</div>
@endsection

