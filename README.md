<div align="center">
  <img src="public/assets/logo.png" alt="FourCinema" height="120"/>
</div>

# FourCinema – Cinema Seat Booking (Laravel + PostgreSQL)

FourCinema is a modern rewrite of the legacy **oldCinemaWeb** project.  
It keeps the original look & feel while adding a full Laravel 12 stack, PostgreSQL persistence, multi‑cinema support, automated showtime generation, user roles, and a responsive booking UX inspired by premium cinema sites.

---

## Table of contents

1. [Tech stack](#tech-stack)
2. [Features](#features)
3. [System architecture](#system-architecture)
4. [Directory structure](#directory-structure)
5. [Local setup](#local-setup)
6. [Database & data seeding](#database--data-seeding)
7. [Automated showtimes life cycle](#automated-showtimes-life-cycle)
8. [Available scripts](#available-scripts)
9. [Testing & QA](#testing--qa)
10. [Further work](#further-work)

---

## Tech stack

| Layer | Technology | Notes |
| --- | --- | --- |
| Backend | **Laravel 12** (PHP 8.4) | MVC pattern, route middleware, Blade templating |
| Database | **PostgreSQL** | JSON aware, trigger support for pruning showtimes |
| ORM | **Eloquent** | Models for Film, Salle, Siege, Seance, Reservation, User, CinemaLocation |
| Frontend build | **Vite** + npm | Compiles Blade-driven CSS/JS |
| Styling | Custom CSS (responsive) | Keeps legacy identity, adds modern UI polish |
| Auth | Laravel session guard | Custom `CheckRole` middleware for admin/client |
| Utilities | Carbon, Faker, artisan seeders/migrations | Deterministic data & schedules |

---

## Features

- 🎞️ **Film catalogue** with Featured / Now Showing / Coming Soon sections and deduplicated listings.
- 📍 **Multi-cinema, multi-hall** hierarchy from the legacy spec with cinema locations, halls (salles) and seats.
- 🪑 **Seat booking flow**: select cinema → date → showtime → seats, all on the film detail page.
- 🔐 **Authentication & roles**: clients book seats, admins manage content plus view dashboards/reservations.
- 📅 **Automated showtimes**: a seeder builds a conflict-free schedule for the upcoming week across all halls. A PostgreSQL trigger removes showtimes older than 7 days to keep the DB clean.
- 🎬 **Rich media**: IMDb poster URLs + YouTube trailers embedded for every non-upcoming film.
- 📊 **Admin dashboard** with KPIs, quick actions, reservation table, CRUD for films / halls / showtimes.
- 🗄️ **Clean data model** with migrations + seeders mirroring the original V-model deliverables.

---

## System architecture

```
┌──────────────┐          ┌───────────────────────┐
│ Blade Views  │◄────────►│ Controllers           │
└─────▲────────┘          └──────────┬────────────┘
      │                              │
      │                      Request validation, role gates
      │                              │
┌─────┴────────┐          ┌──────────▼────────────┐
│ Vite Bundle  │          │ Eloquent Models       │
│ (CSS/JS)     │          └──────────┬────────────┘
└─────▲────────┘                     │
      │                               Data access, relations
      │                               │
┌─────┴────────┐          ┌──────────▼────────────┐
│ PostgreSQL   │◄────────►│ Repositories/Seeders  │
└──────────────┘          └───────────────────────┘
```

- **Bundles / modules** (from the original assignment) map directly to controllers + routes:
  - `FilmsBundle`: `FilmController`, Blade views, admin CRUD.
  - `SallesBundle`: `SalleController`, hall CRUD.
  - `SéancesBundle`: `SeanceController`, showtime management + seat view.
  - `RéservationsBundle`: `ReservationController`, booking + admin dashboard listing.
  - `UtilisateursBundle`: `AuthController`, `CheckRole` middleware, `User` model.
- **Entities** respect the original relationships:
  - `Film` 1‑N `Seance`
  - `Salle` 1‑N `Siege`, 1‑N `Seance`
  - `CinemaLocation` 1‑N `Salle`
  - `User` 1‑N `Reservation`, `Reservation` N‑N `Siege` via serialized field
- **Lifecycle** uses the V-model approach documented in `README`: analysis → DB design → implementation → tests.

---

## Directory structure

```
app/
 ├─ Http/
 │   ├─ Controllers/          # Auth, Film, Salle, Seance, Reservation
 │   └─ Middleware/CheckRole.php
 ├─ Models/                  # Film, Salle, Siege, Seance, Reservation, User, CinemaLocation
bootstrap/
config/
database/
 ├─ migrations/              # Schema for films, salles, sieges, seances, reservations, users, trigger
 └─ seeders/
     ├─ AdminUserSeeder.php
     ├─ CinemaLocationSeeder.php
     ├─ FilmSeeder.php
     ├─ SalleSeeder.php
     ├─ SiegeSeeder.php
     ├─ GenerateWeeklyShowtimesSeeder.php   # builds upcoming showtimes
     └─ DatabaseSeeder.php                  # orchestrates all seeders
public/
resources/
 ├─ css/app.css              # Reworked styling (legacy + upgrades)
 └─ views/                   # Blade templates (layouts, films, auth, reservations, partials)
routes/web.php               # Public, auth, admin routes
```

---

## Local setup

```bash
git clone https://github.com/<you>/CinemaBooking.git
cd CinemaBooking
cp .env.example .env
```

1. **Configure PostgreSQL** in `.env` (defaults used in development):
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=cinema_booking
   DB_USERNAME=postgres
   DB_PASSWORD=1234
   ```
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Generate app key & run migrations + seeders:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
4. Build frontend assets:
   ```bash
   npm run build   # or npm run dev for hot reload
   ```
5. Serve the app:
   ```bash
   php artisan serve
   ```
6. Login with the seeded admin account:
   ```
   Email: admin@fourcinema.com
   Password: admin123
   ```

---

## Database & data seeding

- `FilmSeeder` loads 25+ curated films, including posters + trailers.
- `CinemaLocationSeeder`, `SalleSeeder`, `SiegeSeeder` recreate the physical cinema hierarchy.
- `AdminUserSeeder` provisions both roles.
- `GenerateWeeklyShowtimesSeeder` builds the upcoming week schedule (see next section).

You can reseed at any time:

```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=GenerateWeeklyShowtimesSeeder   # regenerate upcoming week
```

---

## Automated showtimes life cycle

1. **Seeder** (`GenerateWeeklyShowtimesSeeder`)
   - Removes any showtime entries within the incoming week window to prevent duplication.
   - Skips films whose `status = upcoming`.
   - Creates two showtimes per day (10:00, 22:00) for every hall in every cinema, with slight minute offsets per hall/movie to avoid conflicts.
   - Prices vary slightly per hall for realism.

2. **Database trigger** (`add_trigger_cleanup_old_seances.php`)
   - PostgreSQL trigger runs after any insert/update on `seances`.
   - Automatically deletes showtimes whose `date_heure` is more than 7 days old.
   - Keeps the table lean without relying on cron jobs.

This combination ensures the UI always has fresh upcoming data while stale records fall off automatically.

---

## Available scripts

| Command | Purpose |
| --- | --- |
| `php artisan migrate --seed` | Build schema and seed baseline data |
| `php artisan db:seed --class=GenerateWeeklyShowtimesSeeder` | Regenerate upcoming showtimes |
| `php artisan tinker` | Inspect database interactively |
| `npm run dev` / `npm run build` | Build frontend assets via Vite |

---

## Testing & QA

- Manual smoke tests performed:
  - Auth: register, login, role-based nav.
  - Admin dashboard actions: add/edit/delete film, hall, showtime.
  - Booking flow: select cinema/date/time/seats, reservation stored and blocked for future viewers.
  - Mobile responsive layout (Chrome dev tools).
- Recommended next steps:
  - Add Laravel Feature tests for booking conflicts.
  - Cypress (or Playwright) end-to-end flows for seat selection.

---

## Further work

- Payment integration placeholder once the assignment reaches that phase.
- Calendar widget for showtime selection.
- Notifications/Emails after reservation.
- Multi-language support (legacy site was bilingual-ready).

---

Maintained by **FourCinema** team.  
Feel free to open an issue or reach out if you need help deploying or extending the project. ✨
