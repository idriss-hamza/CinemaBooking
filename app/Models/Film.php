<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $table = 'films';

    protected $fillable = [
        'titre',
        'description',
        'duree',
        'affiche',
        'trailer',
        'rating',
        'genre',
        'director',
        'cast',
        'status',
    ];

    public function seances()
    {
        return $this->hasMany(Seance::class, 'film_id');
    }
}
