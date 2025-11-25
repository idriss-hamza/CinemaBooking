<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CinemaLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'phone',
        'description',
        'image',
        'latitude',
        'longitude',
    ];

    public function salles()
    {
        return $this->hasMany(Salle::class, 'cinema_location_id');
    }
}
