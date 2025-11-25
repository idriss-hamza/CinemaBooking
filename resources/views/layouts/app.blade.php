<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FourCinema')</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" href="{{ asset('assets/logo.png') }}">
</head>
<body>
    <header class="header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 1.25rem 2rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000;">
        <div class="logo" style="flex-shrink: 0;">
            <h1 style="margin: 0; cursor: pointer; font-size: 1.75rem;" onclick="window.location.href='{{ route('films.index') }}'">
                <span class="text-blue" style="color: white; font-weight: 700;">Four</span>
                <span class="font-light" style="color: rgba(255,255,255,0.95); font-weight: 300;">Cinema</span>
            </h1>
        </div>
        <nav class="desktop-nav" style="display: flex; gap: 2rem; align-items: center; flex: 1; justify-content: center; margin: 0 2rem;">
            <a href="{{ route('films.index') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
               onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
               onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Movies</a>
            <a href="{{ route('films.upcoming') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
               onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
               onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Coming Soon</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
                       onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
                       onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Dashboard</a>
                    <a href="{{ route('salles.index') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
                       onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
                       onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Halls</a>
                    <a href="{{ route('seances.index') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
                       onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
                       onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Showtimes</a>
                    <a href="{{ route('admin.reservations.index') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
                       onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
                       onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Bookings</a>
                @endif
                <a href="{{ route('reservations.index') }}" style="color: white; text-decoration: none; font-weight: 500; padding: 0.625rem 1.25rem; border-radius: 0.5rem; transition: all 0.3s; font-size: 0.95rem;" 
                   onmouseover="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)'" 
                   onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">My Bookings</a>
            @endauth
        </nav>
        <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
            @auth
                <span class="welcome-text" style="color: white; font-weight: 500; font-size: 0.95rem;">Welcome, {{ Auth::user()->username }}</span>
                <form action="{{ route('auth.logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button class="btn-primary" type="submit" style="background: rgba(255,255,255,0.2); border: 2px solid white; color: white; padding: 0.625rem 1.5rem; border-radius: 0.5rem; font-weight: 500; cursor: pointer; transition: all 0.3s; font-size: 0.95rem;" 
                            onmouseover="this.style.background='white'; this.style.color='#667eea'; this.style.transform='translateY(-2px)'" 
                            onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.color='white'; this.style.transform='translateY(0)'">Logout</button>
                </form>
            @else
                <button class="btn-primary" onclick="window.location.href='{{ route('auth.login.show') }}'" 
                        style="background: white; color: #667eea; padding: 0.625rem 1.5rem; border-radius: 0.5rem; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s; font-size: 0.95rem; box-shadow: 0 2px 8px rgba(0,0,0,0.15);" 
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)'" 
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'">Sign In</button>
            @endauth
        </div>
    </header>
    <main>
        @if(session('success'))
            <div style="background: #4CAF50; color: white; padding: 1rem; margin: 1rem; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background: #f44336; color: white; padding: 1rem; margin: 1rem; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-copyright">
                <p>&copy; 2025 FourCinema. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Contact Us</a>
            </div>
        </div>
    </footer>
    @stack('scripts')
    @yield('scripts')
</body>
</html>
