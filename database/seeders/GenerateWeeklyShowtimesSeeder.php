<?php

namespace Database\Seeders;

use App\Models\CinemaLocation;
use App\Models\Film;
use App\Models\Seance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateWeeklyShowtimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Cleaning old showtimes...');

        // Remove showtimes that already passed (safety in addition to trigger)
        Seance::where('date_heure', '<', now()->subWeek())->delete();

        $startDate = now()->startOfDay()->addDay(); // begin tomorrow
        $dates = collect(range(0, 6))->map(fn ($offset) => $startDate->copy()->addDays($offset));
        $timeSlots = ['10:00', '22:00'];

        // Remove existing showtimes in the target window to prevent duplicates
        Seance::whereBetween('date_heure', [$startDate, $dates->last()->copy()->endOfDay()])->delete();

        $films = Film::where(function ($query) {
            $query->whereNull('status')->orWhere('status', '!=', 'upcoming');
        })->get();

        $cinemas = CinemaLocation::with('salles')->get();

        DB::transaction(function () use ($films, $cinemas, $dates, $timeSlots) {
            foreach ($films as $filmIndex => $film) {
                $offsetMinutes = ($filmIndex % 5) * 2; // small stagger to reduce conflicts

                foreach ($cinemas as $cinema) {
                    $halls = $cinema->salles->sortBy('id')->values();
                    if ($halls->isEmpty()) {
                        continue;
                    }

                    // Use up to 3 halls per cinema (repeat halls if less available)
                    $hallSet = collect(range(0, 2))->map(function ($i) use ($halls) {
                        return $halls[$i % $halls->count()];
                    });

                    foreach ($dates as $date) {
                        foreach ($hallSet as $hallIndex => $hall) {
                            foreach ($timeSlots as $slot) {
                                $dateTime = Carbon::parse($date->format('Y-m-d') . ' ' . $slot)
                                    ->addMinutes($offsetMinutes + $hallIndex);

                                Seance::updateOrCreate(
                                    [
                                        'film_id' => $film->id,
                                        'salle_id' => $hall->id,
                                        'date_heure' => $dateTime,
                                    ],
                                    [
                                        'prix' => 15 + ($hallIndex * 2) + ($film->id % 5),
                                    ]
                                );
                            }
                        }
                    }
                }
            }
        });

        $this->command->info('Showtimes generated for the upcoming week.');
    }
}
