<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [FilmController::class, 'index'])->name('films.index');
Route::get('/films/upcoming', [FilmController::class, 'upcoming'])->name('films.upcoming');
Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

// Authentication routes
Route::get('/signin', [AuthController::class, 'showLoginForm'])->name('auth.login.show');
Route::post('/signin', [AuthController::class, 'login'])->name('auth.login');
Route::get('/signup', [AuthController::class, 'showRegisterForm'])->name('auth.register.show');
Route::post('/signup', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Client routes - Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    
    // Admin routes
    Route::middleware('role:admin')->group(function () {
        // Admin Dashboard
        Route::get('/admin/dashboard', function() {
            $reservations = \App\Models\Reservation::with(['user', 'seance.film', 'seance.salle.cinemaLocation'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
            $totalReservations = \App\Models\Reservation::count();
            $totalFilms = \App\Models\Film::count();
            $totalSeances = \App\Models\Seance::where('date_heure', '>=', now())->count();
            return view('admin.dashboard', compact('reservations', 'totalReservations', 'totalFilms', 'totalSeances'));
        })->name('admin.dashboard');
        
        // Films CRUD - must be before public /films/{film} route
        Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
        Route::post('/films', [FilmController::class, 'store'])->name('films.store');
        Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
        Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
        Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');
        
        // Salles management
        Route::resource('salles', SalleController::class);
        
        // Séances management
        Route::resource('seances', SeanceController::class);
        
        // Reservations management
        Route::get('/admin/reservations', [ReservationController::class, 'index'])->name('admin.reservations.index');
    });
});
