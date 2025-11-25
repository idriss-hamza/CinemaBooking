<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $table = 'salles';

    protected $fillable = [
        'nom',
        'capacite',
        'cinema_location_id',
    ];

    public function cinemaLocation()
    {
        return $this->belongsTo(CinemaLocation::class, 'cinema_location_id');
    }

    public function sieges()
    {
        return $this->hasMany(Siege::class, 'salle_id');
    }

    public function seances()
    {
        return $this->hasMany(Seance::class, 'salle_id');
    }
}
