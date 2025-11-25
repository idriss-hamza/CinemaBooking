@extends('layouts.app')

@section('title', 'Edit Hall - Admin - FourCinema')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Edit Hall</h1>
        <p style="color: #666; font-size: 1rem;">Update hall information</p>
    </div>

    <form action="{{ route('salles.update', $salle->id) }}" method="POST" style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Hall Name *</label>
            <input type="text" name="nom" value="{{ old('nom', $salle->nom) }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('nom')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Capacity *</label>
            <input type="number" name="capacite" value="{{ old('capacite', $salle->capacite) }}" required min="1"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('capacite')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Cinema Location</label>
            <select name="cinema_location_id" style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                <option value="">Select a cinema location</option>
                @foreach($cinemaLocations as $location)
                    <option value="{{ $location->id }}" {{ old('cinema_location_id', $salle->cinema_location_id) == $location->id ? 'selected' : '' }}>
                        {{ $location->name }} - {{ $location->city }}
                    </option>
                @endforeach
            </select>
            @error('cinema_location_id')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn-primary" style="flex: 1;">Update Hall</button>
            <a href="{{ route('salles.index') }}" style="flex: 1; text-align: center; padding: 0.75rem; background: #f5f5f5; color: #1a1a1a; text-decoration: none; border-radius: 0.5rem; font-weight: 500;">Cancel</a>
        </div>
    </form>
</div>
@endsection

