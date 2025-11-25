@extends('layouts.app')

@section('title', 'Edit Movie - Admin - FourCinema')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">Edit Movie</h1>
        <p style="color: #666; font-size: 1rem;">Update movie information</p>
    </div>

    <form action="{{ route('films.update', $film->id) }}" method="POST" style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Title *</label>
            <input type="text" name="titre" value="{{ old('titre', $film->titre) }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('titre')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Description</label>
            <textarea name="description" rows="5"
                      style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">{{ old('description', $film->description) }}</textarea>
            @error('description')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Duration (minutes) *</label>
                <input type="number" name="duree" value="{{ old('duree', $film->duree) }}" required min="1"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                @error('duree')
                    <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Rating</label>
                <input type="text" name="rating" value="{{ old('rating', $film->rating) }}"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                @error('rating')
                    <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Poster URL</label>
            <input type="url" name="affiche" value="{{ old('affiche', $film->affiche) }}"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('affiche')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Trailer URL (YouTube embed)</label>
            <input type="url" name="trailer" value="{{ old('trailer', $film->trailer) }}" placeholder="https://www.youtube.com/embed/..."
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('trailer')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Genre</label>
            <input type="text" name="genre" value="{{ old('genre', $film->genre) }}" placeholder="Action, Drama, Comedy"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('genre')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Director *</label>
            <input type="text" name="director" value="{{ old('director', $film->director) }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('director')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Cast *</label>
            <input type="text" name="cast" value="{{ old('cast', $film->cast) }}" required placeholder="Actor 1, Actor 2, Actor 3"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
            @error('cast')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a1a;">Status</label>
            <select name="status" style="width: 100%; padding: 0.75rem; border: 2px solid #E5E5E5; border-radius: 0.5rem; font-size: 1rem;">
                <option value="now_showing" {{ old('status', $film->status ?? 'now_showing') === 'now_showing' ? 'selected' : '' }}>Now Showing</option>
                <option value="upcoming" {{ old('status', $film->status ?? 'now_showing') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                <option value="archived" {{ old('status', $film->status ?? 'now_showing') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
            @error('status')
                <span style="color: #f44336; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn-primary" style="flex: 1;">Update Movie</button>
            <a href="{{ route('films.show', $film->id) }}" style="flex: 1; text-align: center; padding: 0.75rem; background: #f5f5f5; color: #1a1a1a; text-decoration: none; border-radius: 0.5rem; font-weight: 500;">Cancel</a>
        </div>
    </form>
</div>
@endsection

