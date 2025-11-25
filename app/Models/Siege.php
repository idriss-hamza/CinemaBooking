<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siege extends Model
{
    protected $table = 'sieges';

    protected $fillable = [
        'numero',
        'rangee',
        'position',
        'etat',
        'salle_id',
    ];

    public function salle()
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }
}
