@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="sign">
    <div class="container">
        <h1 class="title">Sign In</h1>
        <form action="{{ route('auth.login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit">Sign In</button>
        </form>
        <div class="links">
            <a href="{{ route('auth.register.show') }}">Don't have an account? Sign up</a>
        </div>
    </div>
</div>
@endsection

