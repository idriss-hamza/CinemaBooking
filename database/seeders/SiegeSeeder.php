<?php

namespace Database\Seeders;

use App\Models\Salle;
use App\Models\Siege;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiegeSeeder extends Seeder
{
    public function run(): void
    {
        $salles = Salle::all();
        $rows = range('A', 'H'); // 8 rows
        $seatsPerRow = 12; // 12 seats per row

        foreach ($salles as $salle) {
            foreach ($rows as $rowLetter) {
                for ($position = 1; $position <= $seatsPerRow; $position++) {
                    Siege::create([
                        'numero' => $rowLetter . $position,
                        'rangee' => $rowLetter,
                        'position' => $position,
                        'etat' => 'disponible',
                        'salle_id' => $salle->id,
                    ]);
                }
            }
        }
    }
}
