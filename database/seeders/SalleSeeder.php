<?php

namespace Database\Seeders;

use App\Models\Salle;
use App\Models\CinemaLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $cinemaLocations = CinemaLocation::all();
        
        foreach ($cinemaLocations as $location) {
            // Create 2-3 halls per cinema location
            $hallCount = rand(2, 3);
            
            for ($i = 1; $i <= $hallCount; $i++) {
                Salle::create([
                    'nom' => 'Salle ' . $i,
                    'capacite' => rand(80, 200),
                    'cinema_location_id' => $location->id,
                ]);
            }
        }
    }
}
