@extends('layouts.app')

@section('title', 'Sign Up')

@section('content')
<div class="sign">
    <div class="container">
        <h1 class="title">Sign Up</h1>
        <form action="{{ route('auth.register') }}" method="POST" id="signup-form">
            @csrf
            <div class="form-group">
                <label for="username">Full Name</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="number">Telephone Number</label>
                <input type="number" id="number" name="number" value="{{ old('number') }}" required>
                @error('number')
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
            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm_password" required>
                @error('confirm_password')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" onclick="return signup()">Signup</button>
        </form>
        <div class="links">
            <a href="{{ route('auth.login.show') }}">Already have an account? Sign in</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function signup() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    const number = document.getElementById('number').value;
    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return false;
    }
    if (email === '' || password === '' || confirmPassword === '' || number === '') {
        alert('Please fill in all fields');
        return false;
    }
    if (number.length !== 8) {
        alert('Phone number must be 8 digits');
        return false;
    }
    if (password.length < 8) {
        alert('Password must be at least 8 characters');
        return false;
    }
    return true;
}
</script>
@endsection

