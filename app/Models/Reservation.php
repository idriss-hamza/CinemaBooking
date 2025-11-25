<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'user_id',
        'seance_id',
        'sieges_reserves',
        'montant_total',
        'statut',
        'date_reservation',
    ];

    protected $casts = [
        'date_reservation' => 'datetime',
        'montant_total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class, 'seance_id');
    }
}
